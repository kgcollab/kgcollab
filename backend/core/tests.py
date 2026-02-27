from django.urls import reverse
from rest_framework import status
from rest_framework.test import APITestCase
from django.contrib.auth import get_user_model

User = get_user_model()

class AccountTests(APITestCase):
    def test_create_user(self):
        """
        Ensure we can create a new account object.
        """
        url = reverse('register')
        data = {
            'username': 'testuser',
            'email': 'test@example.com',
            'password': 'testpassword123',
            'role': 'STUDENT'
        }
        response = self.client.post(url, data, format='json')
        self.assertEqual(response.status_code, status.HTTP_201_CREATED)
        self.assertEqual(User.objects.count(), 1)
        self.assertEqual(User.objects.get().username, 'testuser')
        self.assertEqual(User.objects.get().role, 'STUDENT')

    def test_login_user(self):
        """
        Ensure we can login and get a token.
        """
        # Create user
        User.objects.create_user(username='testuser', password='testpassword123', role='FACULTY')

        url = reverse('token_obtain_pair')
        data = {
            'username': 'testuser',
            'password': 'testpassword123'
        }
        response = self.client.post(url, data, format='json')
        self.assertEqual(response.status_code, status.HTTP_200_OK)
        self.assertTrue('access' in response.data)
        self.assertTrue('refresh' in response.data)

    def test_user_detail(self):
        """
        Ensure we can retrieve user details with a token.
        """
        user = User.objects.create_user(username='testuser', password='testpassword123', role='ADMIN')

        # Get token
        token_url = reverse('token_obtain_pair')
        token_response = self.client.post(token_url, {'username': 'testuser', 'password': 'testpassword123'}, format='json')
        access_token = token_response.data['access']

        # Get details
        url = reverse('user_detail')
        self.client.credentials(HTTP_AUTHORIZATION='Bearer ' + access_token)
        response = self.client.get(url)

        self.assertEqual(response.status_code, status.HTTP_200_OK)
        self.assertEqual(response.data['username'], 'testuser')
        self.assertEqual(response.data['role'], 'ADMIN')
