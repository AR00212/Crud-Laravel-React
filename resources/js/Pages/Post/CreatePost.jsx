import axios from "axios";
import React, { useState } from "react";
import { Link } from "react-router-dom";
import toastr from "toastr";

const CreatePost = () => {
  // Estado para almacenar los datos del nuevo post
  const [post, setPost] = useState({ titulo: "", descripcion: "" });

  // Manejar los cambios en los campos del formulario
  function handleInput(e) {
    const name = e.target.name;
    const value = e.target.value;
    setPost({ ...post, [name]: value });
  }

  // Guardar el post en la base de datos
  async function savePost() {
    try {
      // Enviar una solicitud POST para guardar el post
      let data = await axios.post("http://localhost:8000/api/posts/save", post);
      
      // Limpiar los campos del formulario después de guardar el post
      setPost({ titulo: "", descripcion: "" });
      
      // Mostrar mensaje de éxito
      toastr.success('Post saved successfully');
    } catch (error) {
      // Manejar errores, si los hay, y mostrarlos al usuario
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
              <h1>Adicionar Post</h1>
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
                  onClick={savePost}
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

export default CreatePost;
