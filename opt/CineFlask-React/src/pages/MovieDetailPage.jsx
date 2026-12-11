import { useParams, Link } from 'react-router-dom';

export default function MovieDetailPage({ movies }) {
  // Hook useParams para recuperar el :id (Diapositiva 32)
  const { id } = useParams();
  const movie = movies.find(m => m.id === Number(id));

  if (!movie) {
    return (
      <div className="alert alert-danger my-5 text-center">
        <h4>Película no encontrada</h4>
        <Link to="/movies" className="btn btn-outline-danger mt-3">
          Volver al catálogo
        </Link>
      </div>
    );
  }

  return (
    <div className="card shadow p-4 my-4">
      <nav aria-label="breadcrumb">
        <ol className="breadcrumb">
          <li className="breadcrumb-item"><Link to="/">Inicio</Link></li>
          <li className="breadcrumb-item"><Link to="/movies">Películas</Link></li>
          <li className="breadcrumb-item active">{movie.title}</li>
        </ol>
      </nav>

      <div className="row align-items-center">
        <div className="col-md-4 mb-3 mb-md-0">
          <img
            src={movie.poster}
            alt={movie.title}
            className="img-fluid rounded shadow"
            style={{ maxHeight: '450px', width: '100%', objectFit: 'cover' }}
          />
        </div>
        <div className="col-md-8">
          <h1 className="fw-bold">{movie.title}</h1>
          <hr />
          <p><strong><i className="fas fa-user-tie me-2"></i>Director:</strong> {movie.director}</p>
          <p><strong><i className="fas fa-calendar me-2"></i>Año:</strong> {movie.year}</p>
          <p><strong><i className="fas fa-tag me-2"></i>Género:</strong> {movie.genre}</p>
          <p className="fs-5 text-warning">
            <strong><i className="fas fa-star me-2"></i>Puntuación:</strong> {movie.rating} / 10
          </p>
          <h4 className="mt-4">Sinopsis</h4>
          <p className="lead">{movie.description}</p>

          <Link to="/movies" className="btn btn-secondary mt-3">
            <i className="fas fa-arrow-left me-2"></i>Volver al catálogo
          </Link>
        </div>
      </div>
    </div>
  );
}
