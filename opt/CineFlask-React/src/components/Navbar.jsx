import { Link } from 'react-router-dom';

// Navegación SPA con Link (Diapositiva 10)
export default function Navbar() {
  return (
    <nav className="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
      <div className="container">
        <Link className="navbar-brand fw-bold" to="/">
          <i className="fas fa-film me-2"></i>CineFlask
        </Link>
        <div className="navbar-nav ms-auto flex-row gap-3">
          <Link to="/" className="nav-link text-white">
            <i className="fas fa-home me-1"></i>Inicio
          </Link>
          <Link to="/movies" className="nav-link text-white">
            <i className="fas fa-video me-1"></i>Películas
          </Link>
          <Link to="/add-movie" className="nav-link text-white">
            <i className="fas fa-plus-circle me-1"></i>Añadir
          </Link>
          <Link to="/contact" className="nav-link text-white">
            <i className="fas fa-envelope me-1"></i>Contacto
          </Link>
        </div>
      </div>
    </nav>
  );
}
