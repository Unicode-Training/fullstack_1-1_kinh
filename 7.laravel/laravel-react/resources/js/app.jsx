import ReactDOM from "react-dom/client";
import { Routes, Route, BrowserRouter } from "react-router-dom";
import "../css/app.css";
import Home from "./pages/Home";
import Product from "./pages/Product";
import User from "./pages/User";
import Nav from "./components/Nav";
export const App = () => {
    return (
        <BrowserRouter>
            <div className="flex flex-wrap mx-auto max-w-300">
                <Nav />
                <div className="flex-1">
                    <Routes>
                        <Route path="/" element={<Home />} />
                        <Route path="/products" element={<Product />} />
                        <Route path="/users" element={<User />} />
                    </Routes>
                </div>
            </div>
        </BrowserRouter>
    );
};

const root = document.querySelector("#root");

if (!window.container) {
    window.container = ReactDOM.createRoot(root);
    window.container.render(<App />);
}
