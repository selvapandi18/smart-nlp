from flask import Flask, request, jsonify
import pickle

app = Flask(__name__)

# Load model & vectorizer
model = pickle.load(open("sentiment_model.pkl", "rb"))
vectorizer = pickle.load(open("vectorizer.pkl", "rb"))

@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json()
    text = data.get("text", "")

    if text == "":
        return jsonify({"sentiment": "Neutral"})

    text_vec = vectorizer.transform([text])
    prediction = model.predict(text_vec)[0]

    return jsonify({"sentiment": prediction})

if __name__ == "__main__":
    app.run(debug=True)
