# Siloura – AI-Based Fashion Recommendation System

## Overview

**Siloura** is an AI-based fashion recommendation system developed to provide personalized fashion suggestions based on users' body shapes, fashion preferences, personalities, and different occasions.

The system combines Machine Learning and Rule-Based Reasoning to recommend suitable outfits and help users explore fashion styles that match their individual characteristics.

Siloura aims to make fashion selection easier and more personalized by providing recommendations based on body measurements, personal preferences, and lifestyle scenarios.

## Key Features

### 1. Body Shape Analysis
- Allows users to enter their body measurements, including shoulder, bust, waist, hip, and height.
- Uses a trained Machine Learning model to predict body shape.
- Supports four body shape categories:
  - Pear
  - Rectangle
  - Hourglass
  - Inverted Triangle

### 2. Personalized Fashion Recommendations
- Recommends outfits based on the user's predicted body shape.
- Uses Prolog-based rule reasoning to identify suitable outfit recommendations.
- Provides outfit details and similar outfit suggestions.

### 3. Fashion Style Exploration
Users can explore different fashion styles, including:
- Casual
- Minimalistic
- Street Style
- Old Money

### 4. Personality Quiz
- Allows users to answer personality-related questions.
- Calculates results based on their answers.
- Provides fashion style suggestions according to the quiz results.

### 5. Scenario-Based Style Quiz
- Provides different lifestyle and occasion-based scenarios.
- Suggests suitable fashion styles based on users' selected answers.

### 6. User Account Management
- User registration and login.
- Personal profile management.
- Body measurement analysis.
- Favourite outfit management.

### 7. Outfit Details
- Displays outfit images and descriptions.
- Provides recommendations and similar outfit options.
- Allows logged-in users to add outfits to their favourites.

## Technologies Used

| Category | Technologies |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Machine Learning | Python, Scikit-learn |
| Machine Learning Model | Random Forest Classifier |
| Rule-Based Reasoning | Prolog |
| Integration | PySwip |
| Model Storage | Joblib |
| Development Environment | XAMPP, Visual Studio Code |

## Machine Learning Approach

Siloura uses a **Random Forest Classifier** to predict users' body shapes based on five main body measurements:

- Shoulder
- Bust
- Waist
- Hip
- Height

Additional measurement ratios are engineered to improve the model's ability to identify body shape patterns.

### Model Development

The model was developed using a body measurement dataset. The preprocessing process included:
- Handling missing values.
- Removing duplicate records.
- Checking invalid and zero or negative measurements.
- Detecting and handling outliers using the IQR method.
- Feature engineering through measurement ratios.

### Model Evaluation

The dataset was divided into training and testing sets using an 80:20 stratified split.

| Model | Test Accuracy | Cross-Validation Accuracy |
|---|---:|---:|
| Decision Tree | 93.88% | 90.77% |
| K-Nearest Neighbors | 71.43% | 70.77% |
| Random Forest | 93.88% | 92.82% |

Random Forest was selected as the final model because it achieved the highest cross-validation accuracy.

**Final Model Evaluation:**
- Test Accuracy: 93.88%
- Unseen Test Accuracy: 90.00%
- Precision: 90.45%
- Recall: 90.00%
- F1-Score: 90.11%

The trained model and supporting files are stored using Joblib.

## System Architecture

Siloura combines PHP, Python, MySQL, and Prolog to provide personalized fashion recommendations.

**Body Shape Prediction Workflow:**

1. The user enters body measurements through the PHP interface.
2. PHP validates the submitted measurements.
3. Python loads the trained Random Forest model.
4. The model predicts the user's body shape.
5. The predicted result and measurements are stored in MySQL.
6. The system uses PySwip to communicate with the Prolog recommendation engine.
7. Prolog applies predefined rules to identify suitable outfit recommendations.
8. PHP displays the recommended outfits to the user.

## Project Structure

```text
Siloura Final Project/
│
├── index.php
├── login.php
├── reg.php
├── logout.php
├── measurement.php
├── body_accessment.php
├── predict.php
├── save_body_type.php
├── recommendation.php
├── outfit_detail.php
├── favorites.php
├── profile.php
│
├── personality.php
├── scenario.php
├── result.php
│
├── predict.py
├── detail.py
├── recommend.py
│
├── prolog/
│   └── fashion.pl
│
├── images/
├── Fashion Styles Images/
├── Index images/
├── Quizz/
│
├── best_body_shape_model.joblib
├── bodyshape_encoder.joblib
├── feature_columns.joblib
│
├── nav.php
├── nav.css
├── footer.php
├── script.js
├── style.css
│
└── .gitignore
```

## Installation and Setup

### Prerequisites

Make sure the following software and tools are installed:

- XAMPP (Apache and MySQL)
- Python
- PHP
- SWI-Prolog
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/EaindrayOo-aurora/siloura-final-project-LJMU-.git
```

### 2. Move the Project into XAMPP

Place the project folder inside the XAMPP `htdocs` directory.

For example:

```text
C:\xampp\htdocs\Siloura Final Project
```

### 3. Configure the Database

1. Start Apache and MySQL using XAMPP Control Panel.
2. Open phpMyAdmin.
3. Create the database:

```sql
CREATE DATABASE fashion_recommendation_system;
```

4. Import the project's database schema and required data.
5. Configure your local database connection in `db.php`.

**Note:** Database credentials should remain local and must not be uploaded to GitHub.

### 4. Install Python Dependencies

Install the Python libraries required by the project:

```bash
pip install pandas numpy scikit-learn joblib pyswip
```

SWI-Prolog must also be installed and configured so that PySwip can communicate with it.

### 5. Run the Application

1. Start Apache and MySQL in XAMPP.
2. Make sure the Python model files and Prolog configuration are accessible.
3. Open your browser and navigate to:

```text
http://localhost/Siloura%20Final%20Project/
```

## Future Enhancements

Potential improvements for future development include:

- Integration with e-commerce platforms to purchase recommended outfits.
- Virtual try-on functionality.
- AI-powered fashion chatbot for interactive fashion assistance.
- Expansion of the dataset to improve model generalization.
- More fashion categories and personalized recommendation options.

## Project Information

**Project Name:** Siloura

**Project Type:** Final Year Project

**Domain:** Artificial Intelligence and Fashion Recommendation

**Main Technologies:** PHP, Python, MySQL, Machine Learning, and Prolog

---

*Siloura – Making fashion recommendations more personalized through Artificial Intelligence.*