import React, { useState } from 'react';
import { createStudent } from '../api/studentAPI.js';
import { useNavigate } from 'react-router-dom';

function AddStudent() {
  const [formData, setFormData] = useState({
    roll_number: '',
    class: '',
    section: '',
    name: '',
    email: ''
  });

  const [error, setError] = useState(null);
  const navigate = useNavigate();

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
  e.preventDefault();
  setError(null);
  console.log("Submitting form with data:", formData);  // ADD THIS

  try {
    const response = await createStudent(formData);
    console.log("API response:", response); // ADD THIS

    if (response.status === 201 || response.status === 200) {
      console.log("Navigating to /"); // ADD THIS
      navigate('/');
    } else {
      console.warn("Unexpected status:", response.status); // ADD THIS
      setError("Unexpected response from server.");
    }

  } catch (err) {
    console.error("Create failed:", err); // ADD THIS
    if (err.response && err.response.data?.errors) {
      const messages = Object.values(err.response.data.errors).flat().join(' ');
      setError(messages);
    } else if (err.response && err.response.data?.message) {
      setError(err.response.data.message);
    } else {
      setError("Failed to add student. Please try again.");
    }
  }
};



  return (
    <div className="container mt-5">
      <h2>Add Student</h2>
      {error && <div className="alert alert-danger">{error}</div>}
      <form onSubmit={handleSubmit}>

        <div className="mb-3">
          <label>Roll Number:</label>
          <input
            name="roll_number"
            className="form-control"
            value={formData.roll_number}
            onChange={handleChange}
            required
          />
        </div>

        <div className="mb-3">
          <label>Class:</label>
          <input
            name="class"
            className="form-control"
            value={formData.class}
            onChange={handleChange}
            required
          />
        </div>

        <div className="mb-3">
          <label>Section:</label>
          <input
            name="section"
            className="form-control"
            value={formData.section}
            onChange={handleChange}
            required
          />
        </div>

        <div className="mb-3">
          <label>Name:</label>
          <input
            name="name"
            className="form-control"
            value={formData.name}
            onChange={handleChange}
            required
          />
        </div>

        <div className="mb-3">
          <label>Email:</label>
          <input
            name="email"
            className="form-control"
            type="email"
            value={formData.email}
            onChange={handleChange}
            required
          />
        </div>

        <button className="btn btn-success">Save</button>
      </form>
    </div>
  );
}

export default AddStudent;
