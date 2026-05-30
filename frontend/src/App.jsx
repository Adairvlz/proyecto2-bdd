import { Routes, Route, Link, Navigate } from 'react-router-dom';

import Productos from './pages/Productos';
import Clientes from './pages/Clientes';
import Reportes from './pages/Reportes';
import Dashboard from './pages/Dashboard';
import Login from './pages/Login';

import { useAuth } from './context/AuthContext';

import './App.css';

function App() {
    const { usuario, logout } = useAuth();

    const puedeVerProductos = usuario && ['ADMIN', 'EMPLEADO'].includes(usuario.rol);
    const puedeVerClientes = usuario && ['ADMIN', 'EMPLEADO'].includes(usuario.rol);
    const puedeVerReportes = usuario && ['ADMIN'].includes(usuario.rol);

    if (!usuario) {
        return (
            <div className="container">
                <h1>
                    Panel administrativo - <span>Celtics Store</span>
                </h1>

                <div className="header-line"></div>

                <Routes>
                    <Route path="*" element={<Login />} />
                </Routes>
            </div>
        );
    }

    return (
        <div className="container">

            <h1>
                Panel administrativo - <span>Celtics Store</span>
            </h1>

            <p>
                Sesión: {usuario.nombre} | Rol: {usuario.rol}
            </p>

            <button onClick={logout}>
                Cerrar sesión
            </button>

            <div className="header-line"></div>

            <nav className="tabs">
                <Link to="/">Dashboard</Link>

                {puedeVerProductos && (
                    <Link to="/productos">Productos</Link>
                )}

                {puedeVerClientes && (
                    <Link to="/clientes">Clientes</Link>
                )}

                {puedeVerReportes && (
                    <Link to="/reportes">Reportes</Link>
                )}
            </nav>

            <Routes>
                <Route path="/" element={<Dashboard />} />

                <Route
                    path="/productos"
                    element={puedeVerProductos ? <Productos /> : <Navigate to="/" />}
                />

                <Route
                    path="/clientes"
                    element={puedeVerClientes ? <Clientes /> : <Navigate to="/" />}
                />

                <Route
                    path="/reportes"
                    element={puedeVerReportes ? <Reportes /> : <Navigate to="/" />}
                />

                <Route path="*" element={<Navigate to="/" />} />
            </Routes>

        </div>
    );
}

export default App;