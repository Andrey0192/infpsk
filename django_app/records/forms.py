from django import forms

from .models import Student, University


class UniversityForm(forms.ModelForm):
    class Meta:
        model = University
        fields = ["full_name", "short_name", "founded_on"]
        widgets = {
            "founded_on": forms.DateInput(format="%Y-%m-%d", attrs={"type": "date"}),
        }


class StudentForm(forms.ModelForm):
    class Meta:
        model = Student
        fields = ["full_name", "birth_date", "university", "enrollment_year"]
        widgets = {
            "birth_date": forms.DateInput(format="%Y-%m-%d", attrs={"type": "date"}),
        }
