import { Link } from 'react-router-dom';

// Captura de rutas inexistentes 404 (Diapositiva 34)
export default function NotFoundPage() {
  return (
    <div className="text-center my-5 py-5">
      <h1 className="display-1 fw-bold text-danger">404</h1>
      <h2 className="mb-3">Página no encontrada</h2>
      <p className="text-muted mb-4">
        La ruta a la que intentas acceder no existe en la aplicación.
      </p>
      <Link to="/" className="btn btn-primary">
        <i className="fas fa-home me-2"></i>Volver al inicio
      </Link>
    </div>
  );
}
