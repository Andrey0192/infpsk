import os
from secrets import token_hex

from flask import Flask, redirect, render_template, request, url_for
from flask_login import LoginManager, login_required, login_user, logout_user
from flask_wtf.csrf import CSRFProtect
from sqlalchemy import event
from sqlalchemy.exc import IntegrityError
from werkzeug.security import check_password_hash, generate_password_hash

from forms import LoginForm, RegistrationForm, StudentForm, UniversityForm
from models import Student, University, User, db

app = Flask(__name__)
app.config["SECRET_KEY"] = os.getenv("FLASK_SECRET_KEY") or token_hex(32)
app.config["SQLALCHEMY_DATABASE_URI"] = "sqlite:///records.sqlite3"

db.init_app(app)
CSRFProtect(app)
login_manager = LoginManager(app)
login_manager.login_view = "login"
login_manager.login_message = None


def enable_foreign_keys(connection, _):
    connection.execute("PRAGMA foreign_keys = ON")


with app.app_context():
    event.listen(db.engine, "connect", enable_foreign_keys)


@app.cli.command("init-db")
def init_db():
    db.create_all()


@login_manager.user_loader
def load_user(user_id):
    return db.session.get(User, int(user_id))


@app.get("/")
def index():
    return redirect(url_for("university_list"))


@app.route("/register/", methods=["GET", "POST"])
def register():
    form = RegistrationForm()
    if form.validate_on_submit():
        user = User(
            username=form.username.data.strip(),
            password_hash=generate_password_hash(form.password.data),
        )
        db.session.add(user)
        try:
            db.session.commit()
        except IntegrityError:
            db.session.rollback()
            form.username.errors.append("Это имя пользователя уже занято.")
        else:
            return redirect(url_for("login"))

    return render_template("form.html", form=form, title="Регистрация", submit="Зарегистрироваться")


@app.route("/login/", methods=["GET", "POST"])
def login():
    form = LoginForm()
    if form.validate_on_submit():
        query = db.select(User).filter_by(username=form.username.data.strip())
        user = db.session.execute(query).scalar_one_or_none()
        if user and check_password_hash(user.password_hash, form.password.data):
            login_user(user)
            return redirect(url_for("index"))
        form.password.errors.append("Неверное имя пользователя или пароль.")

    return render_template("form.html", form=form, title="Вход", submit="Войти")


@app.post("/logout/")
@login_required
def logout():
    logout_user()
    return redirect(url_for("index"))


@app.get("/universities/")
def university_list():
    query = db.select(University).order_by(University.full_name, University.id)
    universities = db.session.scalars(query).all()
    return render_template("list.html", records=universities, section="universities")


@app.get("/universities/<int:record_id>/")
def university_detail(record_id):
    university = db.get_or_404(University, record_id)
    return render_template("detail.html", record=university, section="universities")


@app.route("/universities/new/", methods=["GET", "POST"])
@app.route("/universities/<int:record_id>/edit/", methods=["GET", "POST"])
@login_required
def university_form(record_id=None):
    if record_id is None:
        university = University()
        title = "Добавить университет"
    else:
        university = db.get_or_404(University, record_id)
        title = "Изменить университет"

    form = UniversityForm(obj=university)
    if form.validate_on_submit():
        form.populate_obj(university)
        db.session.add(university)
        db.session.commit()
        return redirect(url_for("university_detail", record_id=university.id))

    return render_template("form.html", form=form, title=title)


@app.route("/universities/<int:record_id>/delete/", methods=["GET", "POST"])
def university_delete(record_id):
    university = db.get_or_404(University, record_id)
    if request.method == "POST":
        db.session.delete(university)
        db.session.commit()
        return redirect(url_for("university_list"))

    return render_template("delete.html", record=university, section="universities")


@app.get("/students/")
def student_list():
    query = db.select(Student).order_by(Student.full_name, Student.id)
    students = db.session.scalars(query).all()
    return render_template("list.html", records=students, section="students")


@app.get("/students/<int:record_id>/")
def student_detail(record_id):
    student = db.get_or_404(Student, record_id)
    return render_template("detail.html", record=student, section="students")


@app.route("/students/new/", methods=["GET", "POST"])
@app.route("/students/<int:record_id>/edit/", methods=["GET", "POST"])
@login_required
def student_form(record_id=None):
    if record_id is None:
        student = Student()
        title = "Добавить студента"
    else:
        student = db.get_or_404(Student, record_id)
        title = "Изменить данные студента"

    query = db.select(University).order_by(University.full_name, University.id)
    universities = db.session.scalars(query).all()

    form = StudentForm(obj=student)
    form.university_id.choices = [(university.id, university.full_name) for university in universities]
    if form.validate_on_submit():
        form.populate_obj(student)
        db.session.add(student)
        db.session.commit()
        return redirect(url_for("student_detail", record_id=student.id))

    return render_template(
        "form.html", form=form, title=title, can_save=bool(universities)
    )


@app.route("/students/<int:record_id>/delete/", methods=["GET", "POST"])
def student_delete(record_id):
    student = db.get_or_404(Student, record_id)
    if request.method == "POST":
        db.session.delete(student)
        db.session.commit()
        return redirect(url_for("student_list"))

    return render_template("delete.html", record=student, section="students")
