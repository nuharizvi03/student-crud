import React, { useState, useEffect } from 'react';
import { getStudentById, updateStudent } from '../api/studentAPI';
import { useNavigate, useParams } from 'react-router-dom';

function EditStudent() {
  const { id } = useParams();
  const [form, setForm] = useState({ name: '', email: '' });
  const navigate = useNavigate();

  useEffect(() => {
    const fetchStudent = async () => {
      const res = await getStudentById(id);
      setForm({ name: res.data.name, email: res.data.email });
    };
    fetchStudent();
  }, [id]);

  const handleChange = (e) =>
    setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = async (e) => {
    e.preventDefault();
    await updateStudent(id, form);
    navigate('/');
  };

  return (
    <div className="container mt-5">
      <h2>Edit Student</h2>
      <form onSubmit={handleSubmit}>
        <div className="mb-3">
          <label>Name</label>
          <input type="text" name="name" value={form.name} onChange={handleChange} className="form-control" required />
        </div>
        <div className="mb-3">
          <label>Email</label>
          <input type="email" name="email" value={form.email} onChange={handleChange} className="form-control" required />
        </div>
        <button type="submit" className="btn btn-warning">Update</button>
      </form>
    </div>
  );
}

export default EditStudent;
