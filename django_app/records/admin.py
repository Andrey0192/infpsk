from django.contrib import admin

from .models import Student, University


@admin.register(University)
class UniversityAdmin(admin.ModelAdmin):
    list_display = ["full_name", "short_name", "founded_on"]


@admin.register(Student)
class StudentAdmin(admin.ModelAdmin):
    list_display = ["full_name", "birth_date", "university", "enrollment_year"]
