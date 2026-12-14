from flask_wtf import FlaskForm
from wtforms import DateField, IntegerField, PasswordField, SelectField, StringField
from wtforms.validators import DataRequired, InputRequired, Length, NumberRange


class UniversityForm(FlaskForm):
    full_name = StringField("Полное название", validators=[DataRequired(), Length(max=255)])
    short_name = StringField("Сокращённое название", validators=[DataRequired(), Length(max=80)])
    founded_on = DateField("Дата создания", validators=[DataRequired()])


class StudentForm(FlaskForm):
    full_name = StringField("ФИО", validators=[DataRequired(), Length(max=255)])
    birth_date = DateField("Дата рождения", validators=[DataRequired()])
    university_id = SelectField("Университет", coerce=int, validators=[InputRequired()])
    enrollment_year = IntegerField(
        "Год поступления", validators=[InputRequired(), NumberRange(min=1, max=9999)]
    )


class LoginForm(FlaskForm):
    username = StringField("Имя пользователя", validators=[DataRequired(), Length(max=80)])
    password = PasswordField("Пароль", validators=[InputRequired(), Length(max=128)])


class RegistrationForm(FlaskForm):
    username = StringField("Имя пользователя", validators=[DataRequired(), Length(min=3, max=80)])
    password = PasswordField("Пароль", validators=[InputRequired(), Length(min=8, max=128)])
