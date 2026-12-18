import sys
import json
import joblib
import pandas as pd

def predict_body_shape():
    try:
        if len(sys.argv) < 2:
            raise ValueError("No measurement payload provided.")

        raw_input = sys.argv[1]
        data = json.loads(raw_input)

        # 1. Map lowercase input keys to Capitalized column names
        measurements = {
            'Shoulder': float(data.get('shoulder', 0)),
            'Bust':     float(data.get('bust', 0)),
            'Waist':    float(data.get('waist', 0)),
            'Hip':      float(data.get('hip', 0)),
            'Height':   float(data.get('height', 0))
        }

        # 2. Compute required derived features / ratios safely (avoid division by zero)
        s, b, w, h, ht = (
            measurements['Shoulder'],
            measurements['Bust'],
            measurements['Waist'],
            measurements['Hip'],
            measurements['Height']
        )

        measurements['Bust_Waist']    = b / w if w > 0 else 0
        measurements['Hip_Waist']     = h / w if w > 0 else 0
        measurements['Bust_Hip']       = b / h if h > 0 else 0
        measurements['Shoulder_Hip']   = s / h if h > 0 else 0
        measurements['Waist_Height']   = w / ht if ht > 0 else 0
        measurements['Hip_Bust']       = h / b if b > 0 else 0
        measurements['Shoulder_Bust']  = s / b if b > 0 else 0
        measurements['Shoulder_Waist'] = s / w if w > 0 else 0
        measurements['Hip_Height']     = h / ht if ht > 0 else 0
        measurements['Bust_Height']    = b / ht if ht > 0 else 0

        # Load models
        model = joblib.load('best_body_shape_model.joblib')
        encoder = joblib.load('bodyshape_encoder.joblib')
        feature_columns = joblib.load('feature_columns.joblib')

        # Convert measurements dictionary into Pandas DataFrame
        input_df = pd.DataFrame([measurements])

        # Ensure column ordering matches feature_columns expected by model
        input_df = input_df[feature_columns]

        # 3. Predict shape
        prediction_numeric = model.predict(input_df)

        # Decode label
        if hasattr(encoder, 'inverse_transform'):
            prediction_label = encoder.inverse_transform(prediction_numeric)[0]
        else:
            prediction_label = str(prediction_numeric[0])

        output = {
            "status": "success",
            "body_shape": str(prediction_label)
        }
        print(json.dumps(output))

    except Exception as e:
        error_output = {
            "status": "error",
            "message": str(e)
        }
        print(json.dumps(error_output))

if __name__ == "__main__":
    predict_body_shape()