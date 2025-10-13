import React from 'react';
import ReactDOM from 'react-dom/client';
import App from './App';
import 'bootstrap/dist/css/bootstrap.min.css';

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<App />);


// function App() {
//   const [editingStudent, setEditingStudent] = useState(null);
//   const [reload, setReload] = useState(false);

//   const refreshList = () => setReload(!reload);

//   return (
//     <div className="container mt-5">
//       <h1 className="text-center mb-4">Student CRUD App</h1>

//       <div className="card p-4 mb-4">
//         {editingStudent ? (
//           <StudentEditForm
//             student={editingStudent}
//             onSuccess={() => {
//               setEditingStudent(null);
//               refreshList();
//             }}
//             onCancel={() => setEditingStudent(null)}
//           />
//         ) : (
//           <StudentForm onSuccess={refreshList} />
//         )}
//       </div>

//       <StudentList onEdit={(stu) => setEditingStudent(stu)} reload={reload} />
//     </div>
//   );
// }

// export default App;
