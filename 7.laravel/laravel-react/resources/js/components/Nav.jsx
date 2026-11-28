import { Link } from "react-router-dom";

export default function Nav() {
    return (
        <div className="w-[250px]">
            <ul>
                <li className="py-2">
                    <Link to={"/"}>Dashboard</Link>
                </li>
                <li className="py-2">
                    <Link to={"/products"}>Products</Link>
                </li>
                <li className="py-2">
                    <Link to={"/users"}>Users</Link>
                </li>
            </ul>
        </div>
    );
}
