import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
import pickle
import re  # Import the 're' module for regular expressions

# Load your dataset
data = pd.read_csv('dataset.csv')

# Use the correct column names
X = data['Comment']
y = data['Label']

# Text preprocessing function
def preprocess_text(text):
    text = re.sub(r'\W', ' ', text)  # Remove special characters
    text = text.lower()  # Convert to lowercase
    text = re.sub(r'\s+', ' ', text)  # Remove extra spaces
    return text

# Apply text preprocessing
X = X.apply(preprocess_text)

# Split the data
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Vectorize the text data
vectorizer = TfidfVectorizer()
X_train_vect = vectorizer.fit_transform(X_train)
X_test_vect = vectorizer.transform(X_test)

# Train the model using Logistic Regression
model = LogisticRegression()
model.fit(X_train_vect, y_train)

# Evaluate the model
accuracy = model.score(X_test_vect, y_test)
print(f'Model Accuracy: {accuracy}')

# Save the model and vectorizer
with open('hate_speech_model.pkl', 'wb') as model_file:
    pickle.dump(model, model_file)
with open('vectorizer.pkl', 'wb') as vectorizer_file:
    pickle.dump(vectorizer, vectorizer_file)
