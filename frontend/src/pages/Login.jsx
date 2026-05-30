import { useState } from 'react';
import { useAuth } from '../context/AuthContext';

function Login() {
    const { login } = useAuth();

    const [email, setEmail] = useState('admin@celtics.com');
    const [password, setPassword] = useState('123456');
    const [error, setError] = useState('');

    const iniciarSesion = async () => {
        try {
            const res = await fetch('http://localhost:8000/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });

            const data = await res.json();

            if (!res.ok) {
                setError(data.error || 'Error al iniciar sesión');
                return;
            }

            login(data.usuario);
        } catch (err) {
            setError('No se pudo conectar con el servidor');
        }
    };

    return (
        <>
            <h2>Login</h2>

            {error && <p className="error">{error}</p>}

            <div className="form">
                <input
                    placeholder="Correo"
                    value={email}
                    onChange={e => setEmail(e.target.value)}
                />

                <input
                    placeholder="Contraseña"
                    type="password"
                    value={password}
                    onChange={e => setPassword(e.target.value)}
                />

                <button onClick={iniciarSesion}>
                    Iniciar sesión
                </button>
            </div>

            <p>Usuarios de prueba:</p>
            <ul>
                <li>admin1@celtics.com / 123 - ADMIN</li>
                <li>admin2@celtics.com / 123 - ADMIN</li>
                <li>emp1@celtics.com / 123 - EMPLEADO</li>
                <li>emp2@celtics.com / 123 - EMPLEADO</li>
                <li>emp3@celtics.com / 123 - EMPLEADO</li>
            </ul>
        </>
    );
}

export default Login;