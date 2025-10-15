import React, { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import axios from "axios";
import toastr from "toastr";

const Posts = () => {
  const [posts, setPosts] = useState([]);

  // Fetch all posts
  async function getPosts() {
    try {
      let response = await axios.get("http://localhost:8000/api/posts");
      let postItems = response.data.posts;
      setPosts(postItems);
    } catch (error) {
      toastr.error("Error al obtener las publicaciones.");
      console.error(error);
    }
  }

  // Delete post
  async function deletePost(id) {
    try {
      let response = await axios.get(`http://localhost:8000/api/posts/delete/${id}`);
      toastr.success(response.data.message);
      getPosts();  // Re-fetch posts after deleting
    } catch (error) {
      toastr.error("Error al eliminar la publicación.");
      console.error(error);
    }
  }

  // Fetch posts when component mounts
  useEffect(() => {
    getPosts();
  }, []);

  return (
    <>
      <div className="container mt-2">
        <div className="card">
          <div className="card-header">
            <div className="d-flex justify-content-between align-items-center">
              <h1>CRUD Posts</h1>
              <Link className="btn btn-secondary" to="/create-post">
                Create
              </Link>
            </div>
          </div>
          <div className="card-body">
            <table id="myTable" className="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Titulo</th>
                  <th>Descripcion</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
  {Array.isArray(posts) && posts.length > 0 ? (
    posts.map((post, index) => (
      <tr key={post.id}>
        <td>{index + 1}</td>
        <td>{post.titulo}</td>
        <td>{post.descripcion}</td>
        <td>
          <Link className="btn btn-info" to={`edit-post/${post.id}`}>
            Edit
          </Link>
          <button className="btn btn-danger ms-1" onClick={() => deletePost(post.id)}>
            Delete
          </button>
        </td>
      </tr>
    ))
  ) : (
    <tr>
      <td colSpan="4" className="text-center">Cargando o sin posts</td>
    </tr>
  )}
</tbody>

            </table>
          </div>
        </div>
      </div>
    </>
  );
};

export default Posts;
