from flask import Flask, render_template

app = Flask(__name__, template_folder='templates', static_folder='static')

@app.route('/')
def home():
    return render_template('index.html')

if __name__ == '__main__':
    # Running on port 5001 to avoid conflict with the other application
    app.run(debug=True, port=5001)
