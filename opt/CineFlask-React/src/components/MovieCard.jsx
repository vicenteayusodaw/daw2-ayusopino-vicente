import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function MovieCard({ movie }) {
  // Toggle con estado interno (Diapositiva 21)
  const [isLiked, setIsLiked] = useState(false);

  const toggleLike = () => {
    setIsLiked(!isLiked);
  };

  // Badge condicional de Novedad (Diapositiva 24)
  const isNew = movie.year >= 2024;

  return (
    <div className="card h-100 shadow-sm position-relative">
      {isNew && (
        <span className="position-absolute top-0 end-0 badge bg-success m-2">
          NUEVA
        </span>
      )}

      <img
        src={movie.poster || 'https://via.placeholder.com/300x450?text=Sin+Poster'}
        className="card-img-top"
        alt={movie.title}
        style={{ height: '320px', objectFit: 'cover' }}
      />

      <div className="card-body d-flex flex-column">
        <h5 className="card-title fw-bold">{movie.title}</h5>
        <p className="card-text text-muted mb-1">
          <i className="fas fa-calendar me-1"></i>{movie.year} · {movie.genre}
        </p>
        <p className="text-warning mb-3">
          <i className="fas fa-star me-1"></i>{movie.rating} / 10
        </p>

        <div className="mt-auto d-flex justify-content-between align-items-center">
          <Link to={`/movies/${movie.id}`} className="btn btn-primary btn-sm">
            <i className="fas fa-eye me-1"></i>Ver detalles
          </Link>

          {/* Clase dinámica y ternario (Diapositiva 22) */}
          <button
            className={`btn btn-sm ${isLiked ? 'btn-danger' : 'btn-outline-danger'}`}
            onClick={toggleLike}
            title={isLiked ? 'Quitar de favoritos' : 'Añadir a favoritos'}
          >
            <i className="fas fa-heart me-1"></i>
            {isLiked ? 'Te gusta' : 'Me gusta'}
          </button>
        </div>
      </div>
    </div>
  );
}
