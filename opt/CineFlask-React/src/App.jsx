import { useState } from 'react';
import { Routes, Route } from 'react-router-dom';
import Navbar from './components/Navbar';
import Footer from './components/Footer';

// Páginas (Diapositiva 9)
import HomePage from './pages/HomePage';
import MoviesPage from './pages/MoviesPage';
import MovieDetailPage from './pages/MovieDetailPage';
import AddMoviePage from './pages/AddMoviePage';
import ContactPage from './pages/ContactPage';
import NotFoundPage from './pages/NotFoundPage';

import { initialMovies } from './data/initialMovies';

export default function App() {
  const [movies, setMovies] = useState(initialMovies);

  const handleAddMovie = (newMovie) => {
    setMovies([newMovie, ...movies]);
  };

  return (
    <div className="d-flex flex-column min-vh-100">
      <Navbar />

      <main className="container my-4 flex-grow-1">
        {/* Mapa de rutas de la aplicación (Diapositivas 8, 32 y 34) */}
        <Routes>
          <Route path="/" element={<HomePage />} />
          <Route path="/movies" element={<MoviesPage movies={movies} />} />
          <Route path="/movies/:id" element={<MovieDetailPage movies={movies} />} />
          <Route path="/add-movie" element={<AddMoviePage onAddMovie={handleAddMovie} />} />
          <Route path="/contact" element={<ContactPage />} />
          {/* Ruta comodín 404 (Diapositiva 34) */}
          <Route path="*" element={<NotFoundPage />} />
        </Routes>
      </main>

      <Footer />
    </div>
  );
}
