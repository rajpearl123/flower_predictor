import sys
import joblib
import os

# Absolute path to your model
model_path = r"C:\ml_project\storage\app\private\iris_model.pkl"

# Convert inputs to floats
try:
    features = [float(x) for x in sys.argv[1:]]
except ValueError:
    print("Error: Could not parse features:", sys.argv[1:])
    sys.exit(1)

# Load model
model = joblib.load(model_path)

# Predict
prediction = model.predict([features])
print(prediction[0])
