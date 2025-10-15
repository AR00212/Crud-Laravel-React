import axios from "axios";
import React, { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import toastr from 'toastr';

const EditPost = () => {
  // Estado para almacenar los datos del post
  const [post, setPost] = useState({ titulo: "", descripcion: "" });
  let params = useParams();  // Obtener el id del post desde la URL
  let id = params.id;

  // Obtener el post desde la API
  async function getPost() {
    const config = {
      headers: {
        'Content-Type': 'application/json'
      }
    };
    try {
      let response = await axios.get(`http://localhost:8000/api/posts/get/${id}`, config);
      setPost(response.data.post);
    } catch (error) {
      toastr.error('Error al obtener el post.');
    }
  }

  // Llamar a getPost cuando el componente se monta
  useEffect(() => {
    getPost();
  }, []);

  // Manejar los cambios en los campos del formulario
  function handleInput(e) {
    const name = e.target.name;
    const value = e.target.value;
    setPost({ ...post, [name]: value });
  }

  // Actualizar el post
  async function updatePost() {
    try {
      await axios.post("http://localhost:8000/api/posts/update", post);
      setPost({ titulo: "", descripcion: "" });  // Limpiar el formulario
      getPost();  // Refrescar los datos del post
      toastr.success('Post se modificó satisfactoriamente');
    } catch (error) {
      // Mostrar errores si existen
      let errors = error.response.data.errors;
      for (let key in errors) {
        toastr.error(errors[key]);
      }
    }
  }

  return (
    <>
      <div className="container mt-2">
        <div className="card">
          <div className="card-header">
            <div className="d-flex justify-content-between align-items-center">
              <h1>Editar Post</h1>
              <Link className="btn btn-secondary" to="/">
                Back
              </Link>
            </div>
          </div>
          <div className="card-body">
            <form>
              <div className="form-group">
                <label htmlFor="titulo">Titulo:</label>
                <input
                  type="text"
                  name="titulo"
                  id="titulo"
                  className="form-control"
                  onChange={handleInput}
                  value={post.titulo}
                />
              </div>
              <div className="form-group">
                <label htmlFor="descripcion">Descripcion:</label>
                <input
                  type="text"
                  name="descripcion"
                  id="descripcion"
                  className="form-control"
                  onChange={handleInput}
                  value={post.descripcion}
                />
              </div>
              <div className="form-group mt-2">
                <button
                  type="button"
                  className="btn btn-secondary"
                  onClick={updatePost}
                >
                  Save
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </>
  );
};

export default EditPost;
