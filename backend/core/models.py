from django.contrib.auth.models import AbstractUser
from django.db import models

class User(AbstractUser):
    ROLE_CHOICES = (
        ('CHANCELLOR', 'Chancellor'),
        ('VICE_CHANCELLOR', 'Vice Chancellor'),
        ('PRO_VICE_CHANCELLOR', 'Pro-Vice Chancellor'),
        ('GOVERNING_BODY_MEMBER', 'Governing Body Member'),
        ('TRUSTEE', 'Trustee'),
        ('REGISTRAR', 'Registrar'),
        ('DEAN', 'Dean'),
        ('HOD', 'HOD'),
        ('CONTROLLER_OF_EXAMINATION', 'Controller of Examination'),
        ('CFO', 'CFO'),
        ('HR_HEAD', 'HR Head'),
        ('TRANSPORT_HEAD', 'Transport Head'),
        ('HOSTEL_HEAD', 'Hostel Head'),
        ('IT_ADMIN', 'IT Admin'),
        ('COMPLIANCE_OFFICER', 'Compliance Officer'),
        ('OPERATIONAL_STAFF', 'Operational Staff'),
        ('FACULTY', 'Faculty'),
        ('ASSISTANT_PROFESSOR', 'Assistant Professor'),
        ('LAB_ASSISTANT', 'Lab Assistant'),
        ('LIBRARIAN', 'Librarian'),
        ('ACCOUNTANT', 'Accountant'),
        ('DRIVER', 'Driver'),
        ('SECURITY_GUARD', 'Security Guard'),
        ('NURSE', 'Nurse'),
        ('ADMISSION_COUNSELOR', 'Admission Counselor'),
        ('PLACEMENT_OFFICER', 'Placement Officer'),
        ('STUDENT', 'Student'),
        ('PARENT', 'Parent'),
        ('APPLICANT', 'Applicant'),
        ('ALUMNI', 'Alumni'),
        ('VENDOR', 'Vendor'),
    )
    role = models.CharField(max_length=50, choices=ROLE_CHOICES, default='STUDENT')
    phone_number = models.CharField(max_length=15, blank=True, null=True)

    def __str__(self):
        return f"{self.username} ({self.role})"
