<?php

session_start();
require_once 'db.php';


/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$user_id = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| CHECK MEASUREMENT PARAMETERS
|--------------------------------------------------------------------------
*/

if (
    !isset(
        $_GET['shoulder'],
        $_GET['bust'],
        $_GET['waist'],
        $_GET['hip'],
        $_GET['height']
    )
) {

    header("Location: measurement.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| GET MEASUREMENTS
|--------------------------------------------------------------------------
*/

$shoulder = floatval($_GET['shoulder']);
$bust     = floatval($_GET['bust']);
$waist    = floatval($_GET['waist']);
$hip      = floatval($_GET['hip']);
$height   = floatval($_GET['height']);


$measurements = [

    'shoulder' => $shoulder,
    'bust'     => $bust,
    'waist'    => $waist,
    'hip'      => $hip,
    'height'   => $height

];


/*
|--------------------------------------------------------------------------
| CONVERT MEASUREMENTS TO JSON
|--------------------------------------------------------------------------
*/

$jsonString = json_encode($measurements);


/*
|--------------------------------------------------------------------------
| RUN PYTHON PREDICTION
|--------------------------------------------------------------------------
*/

if (
    strtoupper(
        substr(
            PHP_OS,
            0,
            3
        )
    ) === 'WIN'
) {

    /*
     * Your current Python path.
     */
    $pythonPath =
        "C:\\Users\\PC\\AppData\\Local\\Python\\pythoncore-3.14-64\\python.exe";


    /*
     * If the fixed Python path does not exist,
     * use the normal "python" command.
     */
    if (
        !file_exists(
            $pythonPath
        )
    ) {

        $pythonPath =
            "python";

    }


    /*
     * Escape JSON for Windows command.
     */
    $escapedJson =
        str_replace(
            '"',
            '\"',
            $jsonString
        );


    /*
     * Build Windows command.
     */
    $command =
        '"' .
        $pythonPath .
        '" predict.py "' .
        $escapedJson .
        '" 2>&1';

}
else {

    /*
     * Linux / macOS command.
     */
    $command =
        'python3 predict.py ' .
        escapeshellarg(
            $jsonString
        ) .
        ' 2>&1';

}


/*
|--------------------------------------------------------------------------
| EXECUTE PYTHON
|--------------------------------------------------------------------------
*/

$responseJson =
    shell_exec(
        $command
    );


/*
|--------------------------------------------------------------------------
| DECODE PYTHON RESPONSE
|--------------------------------------------------------------------------
*/

$result =
    json_decode(
        $responseJson,
        true
    );


/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

if (
    is_array($result) &&
    isset($result['status']) &&
    $result['status'] === 'success'
) {

    /*
     * Get predicted body shape.
     */
    $body_shape =
        trim(
            $result['body_shape']
        );


    /*
    |--------------------------------------------------------------------------
    | STORE BODY TYPE IN SESSION
    |--------------------------------------------------------------------------
    */

    $_SESSION['body_type'] =
        $body_shape;


    /*
    |--------------------------------------------------------------------------
    | STORE CURRENT MEASUREMENTS IN SESSION
    |--------------------------------------------------------------------------
    */

    $_SESSION['current_measurements'] =
        $measurements;


    /*
    |--------------------------------------------------------------------------
    | SAVE MEASUREMENTS TO DATABASE
    |--------------------------------------------------------------------------
    |
    | This is the important part.
    |
    | Every successful body-type calculation creates
    | a new measurement record for the user.
    |
    | profile.php will then retrieve the newest record
    | using:
    |
    | ORDER BY id DESC LIMIT 1
    |
    */

    $measurement_stmt = $conn->prepare("
        INSERT INTO user_measurements
        (
            user_id,
            shoulder,
            bust,
            waist,
            hip,
            height
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");


    if (!$measurement_stmt) {

        $_SESSION['prediction_error'] =
            "Unable to prepare measurement database query: " .
            $conn->error;

        header("Location: measurement.php");
        exit();

    }


    $measurement_stmt->bind_param(
        "iddddd",
        $user_id,
        $shoulder,
        $bust,
        $waist,
        $hip,
        $height
    );


    if (!$measurement_stmt->execute()) {

        $measurement_stmt->close();

        $_SESSION['prediction_error'] =
            "Unable to save your measurements: " .
            $conn->error;

        header("Location: measurement.php");
        exit();

    }


    $measurement_stmt->close();


    /*
    |--------------------------------------------------------------------------
    | UPDATE CURRENT BODY TYPE IN USERS TABLE
    |--------------------------------------------------------------------------
    |
    | This updates the user's CURRENT body type.
    |
    | recommendation.php reads body_type from users,
    | so recommendations will immediately use the new
    | body type.
    |
    */

    $update_stmt =
        $conn->prepare("
            UPDATE users
            SET body_type = ?
            WHERE user_id = ?
        ");


    if (!$update_stmt) {

        $_SESSION['prediction_error'] =
            "Unable to update your body type: " .
            $conn->error;

        header("Location: measurement.php");
        exit();

    }


    $update_stmt->bind_param(
        "si",
        $body_shape,
        $user_id
    );


    if (!$update_stmt->execute()) {

        $update_stmt->close();

        $_SESSION['prediction_error'] =
            "Unable to update your body type: " .
            $conn->error;

        header("Location: measurement.php");
        exit();

    }


    $update_stmt->close();


    /*
    |--------------------------------------------------------------------------
    | CLEAR OLD TEMPORARY SESSION VALUES
    |--------------------------------------------------------------------------
    */

    unset(
        $_SESSION['temp_body_shape_result']
    );

    unset(
        $_SESSION['temp_measurements']
    );


    /*
    |--------------------------------------------------------------------------
    | GO TO RESULT PAGE
    |--------------------------------------------------------------------------
    */

    header(
        "Location: result.php"
    );

    exit();

}


/*
|--------------------------------------------------------------------------
| PREDICTION ERROR
|--------------------------------------------------------------------------
*/

$errorMsg =
    $result['message']
    ??
    (
        'Python execution error: ' .
        trim(
            $responseJson
        )
    );


$_SESSION['prediction_error'] =
    $errorMsg;


/*
|--------------------------------------------------------------------------
| RETURN TO MEASUREMENT PAGE
|--------------------------------------------------------------------------
*/

header(
    "Location: measurement.php"
);

exit();

?>