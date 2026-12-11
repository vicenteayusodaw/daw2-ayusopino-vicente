import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

export default function AddMoviePage({ onAddMovie }) {
  // Navegación programática (Diapositiva 33)
  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    title: '',
    director: '',
    year: '',
    genre: '',
    rating: '',
    description: '',
    poster: ''
  });

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = (e) => {
    e.preventDefault();

    const newMovie = {
      ...formData,
      id: Date.now(),
      year: Number(formData.year),
      rating: parseFloat(formData.rating) || 0
    };

    onAddMovie(newMovie);
    // Redirige al catálogo tras guardar (Diapositiva 33)
    navigate('/movies');
  };

  return (
    <div className="card shadow p-4 mx-auto" style={{ maxWidth: '700px' }}>
      <h2 className="mb-4"><i className="fas fa-plus-circle me-2"></i>Añadir Película</h2>
      <form onSubmit={handleSubmit}>
        <div className="mb-3">
          <label className="form-label">Título *</label>
          <input
            type="text"
            name="title"
            className="form-control"
            value={formData.title}
            onChange={handleChange}
            required
          />
        </div>

        <div className="row">
          <div className="col-md-6 mb-3">
            <label className="form-label">Director</label>
            <input
              type="text"
              name="director"
              className="form-control"
              value={formData.director}
              onChange={handleChange}
            />
          </div>
          <div className="col-md-3 mb-3">
            <label className="form-label">Año</label>
            <input
              type="number"
              name="year"
              className="form-control"
              value={formData.year}
              onChange={handleChange}
            />
          </div>
          <div className="col-md-3 mb-3">
            <label className="form-label">Puntuación (0-10)</label>
            <input
              type="number"
              step="0.1"
              min="0"
              max="10"
              name="rating"
              className="form-control"
              value={formData.rating}
              onChange={handleChange}
            />
          </div>
        </div>

        <div className="mb-3">
          <label className="form-label">Género</label>
          <input
            type="text"
            name="genre"
            className="form-control"
            value={formData.genre}
            onChange={handleChange}
          />
        </div>

        <div className="mb-3">
          <label className="form-label">URL del Póster</label>
          <input
            type="url"
            name="poster"
            className="form-control"
            value={formData.poster}
            onChange={handleChange}
            placeholder="https://..."
          />
        </div>

        <div className="mb-3">
          <label className="form-label">Descripción</label>
          <textarea
            name="description"
            rows="3"
            className="form-control"
            value={formData.description}
            onChange={handleChange}
          ></textarea>
        </div>

        <button type="submit" className="btn btn-success me-2">
          <i className="fas fa-save me-1"></i>Guardar película
        </button>
        <button
          type="button"
          className="btn btn-secondary"
          onClick={() => navigate('/movies')}
        >
          Cancelar
        </button>
      </form>
    </div>
  );
}
