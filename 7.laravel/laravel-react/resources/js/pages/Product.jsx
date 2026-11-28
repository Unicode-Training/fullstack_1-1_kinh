import { useEffect, useState } from "react";
import { api } from "../lib/axios";
export default function Product() {
    const [products, setProducts] = useState([]);
    const [error, setError] = useState(null);
    useEffect(() => {
        const fetchProduct = async () => {
            try {
                const response = await api.get("/products");
                const products = response.data;
                setProducts(products);
            } catch (error) {
                setError(error.message);
            }
        };
        fetchProduct();
    }, []);

    if (error) {
        return <p className="text-3xl">{error}</p>;
    }
    return (
        <div>
            <h1 className="text-3xl">Product</h1>
            <div className="gap-5 grid grid-cols-3">
                {products.map((product) => (
                    <div key={product.id}>
                        <img src={product.thumbnail} className="block mb-3" />
                        <h3 className="mb-3 font-medium text-2xl">
                            {product.name}
                        </h3>
                        <p>{product.price.toLocaleString()}đ</p>
                    </div>
                ))}
            </div>
        </div>
    );
}
