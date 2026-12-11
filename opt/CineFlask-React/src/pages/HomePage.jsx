import { Link } from 'react-router-dom';

export default function HomePage() {
  return (
    <div className="p-5 mb-4 bg-primary text-white rounded-3 shadow-sm">
      <div className="container-fluid py-5">
        <h1 className="display-4 fw-bold">¡Bienvenido a CineFlask!</h1>
        <p className="col-md-8 fs-4">
          Migración de Flask a React. Explora nuestra cartelera, consulta detalles y gestiona tus películas sin recargas de página.
        </p>
        <Link to="/movies" className="btn btn-light btn-lg text-primary fw-bold">
          <i className="fas fa-video me-2"></i>Explorar Catálogo
        </Link>
      </div>
    </div>
  );
}
