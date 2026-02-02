from flask import Flask, render_template, jsonify, request
from database import db
from models import Test, Question, Option
import os

app = Flask(__name__)
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///testbook.db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False

db.init_app(app)

# API Routes

@app.route('/api/tests', methods=['GET'])
def get_tests():
    tests = Test.query.all()
    return jsonify([test.to_dict() for test in tests])

@app.route('/api/tests/<int:test_id>', methods=['GET'])
def get_test_details(test_id):
    test = db.get_or_404(Test, test_id)
    return jsonify(test.to_dict())

@app.route('/api/tests/<int:test_id>/questions', methods=['GET'])
def get_test_questions(test_id):
    test = db.get_or_404(Test, test_id)
    questions_data = []
    for q in test.questions:
        q_dict = q.to_dict()
        questions_data.append(q_dict)
    return jsonify(questions_data)

@app.route('/api/tests/<int:test_id>/submit', methods=['POST'])
def submit_test(test_id):
    data = request.json
    # Expected data: { "responses": { "question_id": "option_id" } }
    responses = data.get('responses', {})

    test = db.get_or_404(Test, test_id)
    score = 0
    total_possible_score = 0

    results = {
        'total_questions': len(test.questions),
        'attempted': len(responses),
        'correct': 0,
        'incorrect': 0,
        'score': 0
    }

    # Create a map of questions for easier lookup
    questions_map = {q.id: q for q in test.questions}

    for q_id_str, opt_id_str in responses.items():
        try:
            q_id = int(q_id_str)
            opt_id = int(opt_id_str)
        except ValueError:
            continue

        question = questions_map.get(q_id)
        if not question:
            continue

        selected_option = db.session.get(Option, opt_id)
        if selected_option and selected_option.question_id == q_id:
            if selected_option.is_correct:
                score += question.marks
                results['correct'] += 1
            else:
                score -= question.negative_marks
                results['incorrect'] += 1

    results['score'] = score
    return jsonify(results)


# Frontend Routes (Placeholders)
@app.route('/')
def index():
    return render_template('index.html')

@app.route('/tests/<int:test_id>/instructions')
def instructions(test_id):
    return render_template('instructions.html', test_id=test_id)

@app.route('/tests/<int:test_id>/start')
def start_test(test_id):
    return render_template('test.html', test_id=test_id)

@app.route('/results')
def results():
    return render_template('result.html')

if __name__ == '__main__':
    with app.app_context():
        db.create_all()
    app.run(debug=True, port=5000)
