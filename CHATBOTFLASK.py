import openai
from flask import Flask, request, jsonify

app = Flask(__name__)

# Set your OpenAI API key
openai.api_key = 'YOUR_API_KEY_HERE'


@app.route("/chatbot", methods=["POST"])
def chatbot():
    user_message = request.json.get("message")

    # Interact with OpenAI API
    response = openai.ChatCompletion.create(
        model="gpt-3.5-turbo",
        messages=[
            {"role": "system", "content": "You are a customer care assistant."},
            {"role": "user", "content": user_message}
        ]
    )

    # Get the response
    ai_response = response['choices'][0]['message']['content']

    return jsonify({"response": ai_response})


if __name__ == "__main__":
    app.run(port=5000)
