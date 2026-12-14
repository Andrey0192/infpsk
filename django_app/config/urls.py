from django.contrib import admin
from django.urls import path, reverse_lazy
from django.views.generic import (
    CreateView,
    DeleteView,
    DetailView,
    ListView,
    RedirectView,
    UpdateView,
)

from records.forms import StudentForm, UniversityForm
from records.models import Student, University

universities = {"section": "universities"}
students = {"section": "students"}

urlpatterns = [
    path("", RedirectView.as_view(pattern_name="university_list"), name="index"),
    path("admin/", admin.site.urls),
    path(
        "universities/",
        ListView.as_view(model=University, template_name="list.html", extra_context=universities),
        name="university_list",
    ),
    path(
        "universities/new/",
        CreateView.as_view(
            model=University,
            form_class=UniversityForm,
            template_name="form.html",
            extra_context={"title": "Добавить университет"},
        ),
        name="university_create",
    ),
    path(
        "universities/<int:pk>/",
        DetailView.as_view(model=University, template_name="detail.html", extra_context=universities),
        name="university_detail",
    ),
    path(
        "universities/<int:pk>/edit/",
        UpdateView.as_view(
            model=University,
            form_class=UniversityForm,
            template_name="form.html",
            extra_context={"title": "Изменить университет"},
        ),
        name="university_update",
    ),
    path(
        "universities/<int:pk>/delete/",
        DeleteView.as_view(
            model=University,
            template_name="delete.html",
            success_url=reverse_lazy("university_list"),
            extra_context=universities,
        ),
        name="university_delete",
    ),
    path(
        "students/",
        ListView.as_view(model=Student, template_name="list.html", extra_context=students),
        name="student_list",
    ),
    path(
        "students/new/",
        CreateView.as_view(
            model=Student,
            form_class=StudentForm,
            template_name="form.html",
            extra_context={"title": "Добавить студента"},
        ),
        name="student_create",
    ),
    path(
        "students/<int:pk>/",
        DetailView.as_view(model=Student, template_name="detail.html", extra_context=students),
        name="student_detail",
    ),
    path(
        "students/<int:pk>/edit/",
        UpdateView.as_view(
            model=Student,
            form_class=StudentForm,
            template_name="form.html",
            extra_context={"title": "Изменить данные студента"},
        ),
        name="student_update",
    ),
    path(
        "students/<int:pk>/delete/",
        DeleteView.as_view(
            model=Student,
            template_name="delete.html",
            success_url=reverse_lazy("student_list"),
            extra_context=students,
        ),
        name="student_delete",
    ),
]
