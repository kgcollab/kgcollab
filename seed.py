from app import app
from database import db
from models import Test, Question, Option
from datetime import datetime, timedelta

def seed_data():
    with app.app_context():
        db.create_all()

        # Clear existing data
        Option.query.delete()
        Question.query.delete()
        Test.query.delete()

        # Test 1: General Knowledge
        test1 = Test(
            title="General Knowledge Mock Test",
            description="A test to check your general knowledge.",
            duration_minutes=15,
            total_marks=20,
            start_time=datetime.now(),
            end_time=datetime.now() + timedelta(days=7),
            language="English"
        )
        db.session.add(test1)
        db.session.commit() # Commit to get ID

        q1 = Question(test_id=test1.id, text="What is the capital of France?", marks=2, negative_marks=0.5)
        db.session.add(q1)
        db.session.commit()

        db.session.add(Option(question_id=q1.id, text="Berlin", is_correct=False))
        db.session.add(Option(question_id=q1.id, text="Madrid", is_correct=False))
        db.session.add(Option(question_id=q1.id, text="Paris", is_correct=True))
        db.session.add(Option(question_id=q1.id, text="Lisbon", is_correct=False))

        q2 = Question(test_id=test1.id, text="Which planet is known as the Red Planet?", marks=2, negative_marks=0.5)
        db.session.add(q2)
        db.session.commit()

        db.session.add(Option(question_id=q2.id, text="Earth", is_correct=False))
        db.session.add(Option(question_id=q2.id, text="Mars", is_correct=True))
        db.session.add(Option(question_id=q2.id, text="Jupiter", is_correct=False))
        db.session.add(Option(question_id=q2.id, text="Saturn", is_correct=False))


        # Test 2: Mathematics
        test2 = Test(
            title="Mathematics Speed Test",
            description="Test your calculation speed.",
            duration_minutes=10,
            total_marks=10,
            start_time=datetime.now(),
            end_time=datetime.now() + timedelta(days=5),
            language="English"
        )
        db.session.add(test2)
        db.session.commit()

        q3 = Question(test_id=test2.id, text="What is 15 + 27?", marks=5, negative_marks=1)
        db.session.add(q3)
        db.session.commit()

        db.session.add(Option(question_id=q3.id, text="40", is_correct=False))
        db.session.add(Option(question_id=q3.id, text="42", is_correct=True))
        db.session.add(Option(question_id=q3.id, text="45", is_correct=False))
        db.session.add(Option(question_id=q3.id, text="32", is_correct=False))

        q4 = Question(test_id=test2.id, text="What is 12 * 12?", marks=5, negative_marks=1)
        db.session.add(q4)
        db.session.commit()

        db.session.add(Option(question_id=q4.id, text="124", is_correct=False))
        db.session.add(Option(question_id=q4.id, text="144", is_correct=True))
        db.session.add(Option(question_id=q4.id, text="148", is_correct=False))
        db.session.add(Option(question_id=q4.id, text="100", is_correct=False))


        db.session.commit()
        print("Database seeded successfully!")

if __name__ == '__main__':
    seed_data()
