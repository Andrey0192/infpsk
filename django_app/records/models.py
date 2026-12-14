from django.core.validators import MaxValueValidator, MinValueValidator
from django.db import models
from django.urls import reverse


class University(models.Model):
    full_name = models.CharField("Полное название", max_length=255)
    short_name = models.CharField("Сокращённое название", max_length=80)
    founded_on = models.DateField("Дата создания")

    class Meta:
        ordering = ["full_name", "pk"]
        verbose_name = "университет"
        verbose_name_plural = "университеты"

    def __str__(self):
        return self.full_name

    def get_absolute_url(self):
        return reverse("university_detail", args=[self.pk])


class Student(models.Model):
    full_name = models.CharField("ФИО", max_length=255)
    birth_date = models.DateField("Дата рождения")
    university = models.ForeignKey(University, models.CASCADE, verbose_name="Университет")
    enrollment_year = models.PositiveSmallIntegerField(
        "Год поступления", validators=[MinValueValidator(1), MaxValueValidator(9999)]
    )

    class Meta:
        ordering = ["full_name", "pk"]
        verbose_name = "студент"
        verbose_name_plural = "студенты"

    def __str__(self):
        return self.full_name

    def get_absolute_url(self):
        return reverse("student_detail", args=[self.pk])
