import { RouterProvider } from "react-router-dom";
import AuthProvider from "./providers/AuthProvider";
import router from "./router";
import { useEffect } from "react";
function App() {
    useEffect(() => {
        const handleWheel = (event) => {
            if (document.activeElement.type === 'number') {
                event.preventDefault();
            }
        };
        window.addEventListener('wheel', handleWheel, { passive: false });
        return () => {
            window.removeEventListener('wheel', handleWheel, { passive: false });
        };
    }, []);
    return (
        <AuthProvider>
            <RouterProvider router={router} />
        </AuthProvider>
    );
}

export default App;
