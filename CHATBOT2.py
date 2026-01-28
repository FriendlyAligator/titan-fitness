import openai
from flask import Flask, request, jsonify

# Initialize Flask app
app = Flask(__name__)

# Set up OpenAI API Key
openai.api_key = 'YOUR_API_KEY_HERE'

# Create a chatbot function that takes user input and generates a response


def generate_response(prompt):
    response = openai.ChatCompletion.create(
        model="gpt-4",  # Choose the model (e.g., gpt-4 or gpt-3.5-turbo)
        messages=[{"role": "system", "content": "You are a helpful assistant."},
                  {"role": "user", "content": prompt}]
    )
    return response['choices'][0]['message']['content']

# Define route for interacting with the chatbot


@app.route("/chat", methods=["POST"])
def chat():
    data = request.json
    user_input = data.get("message", "")
    if user_input:
        bot_response = generate_response(user_input)
        return jsonify({"response": bot_response})
    else:
        return jsonify({"response": "Please provide a message."}), 400


if __name__ == "__main__":
    app.run(debug=True)
