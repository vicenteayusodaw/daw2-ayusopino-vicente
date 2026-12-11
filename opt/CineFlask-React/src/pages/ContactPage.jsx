
import React from "react";

function ContactPage() {
    return (
        <div className="container mt-5">
            <h2 className="text-center mb-4">Formulario de contacto</h2>

            <div className="row justify-content-center">
                <div className="col-md-6">
                    <form>
                        <div className="mb-3">
                            <label htmlFor="nombre" className="form-label">
                                Nombre
                            </label>
                            <input
                                type="text"
                                className="form-control"
                                id="nombre"
                                name="nombre"
                                placeholder="Introduce tu nombre"
                                required
                            />
                        </div>

                        <div className="mb-3">
                            <label htmlFor="email" className="form-label">
                                Email
                            </label>
                            <input
                                type="email"
                                className="form-control"
                                id="email"
                                name="email"
                                placeholder="Introduce tu email"
                                required
                            />
                        </div>

                        <div className="mb-3">
                            <label htmlFor="mensaje" className="form-label">
                                Mensaje
                            </label>
                            <textarea
                                className="form-control"
                                id="mensaje"
                                name="mensaje"
                                rows="5"
                                placeholder="Escribe tu mensaje"
                                required
                            ></textarea>
                        </div>

                        <button type="submit" className="btn btn-primary w-100">
                            Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
    );
}

export default ContactPage;
