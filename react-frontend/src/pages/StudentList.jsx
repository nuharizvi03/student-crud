import React, { useEffect, useState } from 'react';
import { getStudents, deleteStudent } from '../api/studentAPI.js';
import { Link } from 'react-router-dom';

function StudentList() {
  const [students, setStudents] = useState([]);   // Always an array
  const [loading, setLoading] = useState(true);

  const fetchStudents = async () => {
    try {
      const res = await getStudents();
      console.log("API response:", res.data);  // Check this in browser Console!

      // Handle both res.data and res.data.data formats
      const studentArray = Array.isArray(res.data) ? res.data : res.data?.data || [];
      setStudents(studentArray);

    } catch (err) {
      console.error("Error fetching students", err);
      setStudents([]);  // prevent map crash
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = async (id) => {
    if (window.confirm("Are you sure to delete?")) {
      try {
        await deleteStudent(id);
        fetchStudents();
      } catch (error) {
        console.error("Delete failed", error);
      }
    }
  };

  useEffect(() => {
    fetchStudents();
  }, []);

  return (
    <div className="container mt-5">
      <h2 className="mb-4">Student List</h2>
      <Link to="/add" className="btn btn-primary mb-3">Add Student</Link>

      {loading ? (
        <p>Loading...</p>
      ) : students.length === 0 ? (
        <p>No students found.</p>
      ) : (
        <table className="table table-bordered">
          <thead className="table-light">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {students.map((student) => (
              <tr key={student.id}>
                <td>{student.id}</td>
                <td>{student.name}</td>
                <td>{student.email}</td>
                <td>
                  <Link to={`/edit/${student.id}`} className="btn btn-warning btn-sm me-2">Edit</Link>
                  <button onClick={() => handleDelete(student.id)} className="btn btn-danger btn-sm">Delete</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}

export default StudentList;
