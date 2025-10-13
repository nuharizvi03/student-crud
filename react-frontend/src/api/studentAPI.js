import axios from 'axios';

axios.interceptors.response.use(
  response => response,
  error => {
    console.error("Axios Interceptor Error:", error);
    return Promise.reject(error);
  }
);

const BASE_URL = 'http://127.0.0.1:8000/api/';

export const createStudent = (data) => {
  return axios.post(`${BASE_URL}students`, data);
};

export const getStudents = () => {
  return axios.get(`${BASE_URL}students`);
};

export const deleteStudent = (id) => {
  return axios.delete(`${BASE_URL}students/${id}`);
};

export const getStudentById = (id) => {
  return axios.get(`${BASE_URL}students/${id}`);
};

export const updateStudent = (id, student) => {
  return axios.put(`${BASE_URL}students/${id}`, student);
};
