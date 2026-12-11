import { useState } from 'react';
import MovieCard from '../components/MovieCard';

export default function MoviesPage({ movies }) {
  // Estado del buscador (Diapositiva 25)
  const [search, setSearch] = useState('');

  // Derived State (Diapositiva 25): calculamos filtradas al vuelo
  const filteredMovies = movies.filter(movie =>
    movie.title.toLowerCase().includes(search.toLowerCase()) ||
    movie.genre.toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div>
      <div className="d-flex justify-content-between align-items-center mb-4">
        <h2><i className="fas fa-film me-2"></i>Catálogo de Películas</h2>
        <span className="badge bg-primary fs-6">
          {filteredMovies.length} disponibles
        </span>
      </div>

      {/* Input controlado (Diapositiva 26) */}
      <div className="mb-4">
        <input
          type="text"
          className="form-control form-control-lg"
          placeholder="Buscar película por título o género..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />
      </div>

      {/* Renderizado con Map y Grid de Bootstrap (Diapositivas 13 y 19) */}
      <div className="row">
        {filteredMovies.map(movie => (
          <div key={movie.id} className="col-12 col-md-6 col-lg-4 mb-4">
            <MovieCard movie={movie} />
          </div>
        ))}
      </div>

      {filteredMovies.length === 0 && (
        <div className="text-center py-5">
          <i className="fas fa-search fa-3x text-muted mb-3"></i>
          <h4>No se encontraron películas con "{search}"</h4>
        </div>
      )}
    </div>
  );
}
