import ReactDOM from "react-dom/client";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { api } from "../../libs/axios";
import { createProductSchema } from "../../schema/product-schema";
import { Toaster, toast } from "sonner";
export default function ProductDetail() {
    const {
        register,
        handleSubmit,
        formState: { isSubmitting, errors },
    } = useForm({
        resolver: zodResolver(createProductSchema),
    });

    const onSubmit = async (data) => {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");
        data.status = data.status ? "publish" : "draft";
        // try {
        //     await api.post("/products/create", data);
        //     toast.success("Thêm thành công");
        //     window.location.href = "/products";
        // } catch (error) {
        //     toast.error(error.response.data.message);
        // }
        await fetch(`/products/create`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify(data),
        });
    };
    return (
        <div>
            <h1 className="text-3xl">Product Detail</h1>
            <form onSubmit={handleSubmit(onSubmit)}>
                <div className="mb-3">
                    <label htmlFor="" className="block mb-2 font-medium">
                        Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        className="px-3 py-1 border border-[#ddd] outline-none w-full"
                        placeholder="Name..."
                        {...register("name")}
                    />
                    {errors.name && (
                        <span className="text-red-600">
                            {errors.name.message}
                        </span>
                    )}
                </div>
                <div className="mb-3">
                    <label htmlFor="" className="block mb-2 font-medium">
                        Price
                    </label>
                    <input
                        type="number"
                        name="price"
                        className="px-3 py-1 border border-[#ddd] outline-none w-full"
                        placeholder="Price..."
                        {...register("price")}
                    />
                    {errors.price && (
                        <span className="text-red-600">
                            {errors.price.message}
                        </span>
                    )}
                </div>
                <div className="mb-3">
                    <label htmlFor="" className="block mb-2 font-medium">
                        Sale Price
                    </label>
                    <input
                        type="number"
                        name="sale_price"
                        className="px-3 py-1 border border-[#ddd] outline-none w-full"
                        placeholder="Sale Price..."
                        {...register("sale_price")}
                    />
                    {errors.sale_price && (
                        <span className="text-red-600">
                            {errors.sale_price.message}
                        </span>
                    )}
                </div>
                <div className="mb-3">
                    <label htmlFor="" className="block mb-2 font-medium">
                        Description
                    </label>
                    <textarea
                        name="description"
                        className="px-3 py-1 border border-[#ddd] outline-none w-full h-50"
                        placeholder="Description..."
                        {...register("description")}
                    ></textarea>
                    {errors.description && (
                        <span className="text-red-600">
                            {errors.description.message}
                        </span>
                    )}
                </div>
                <div className="mb-3">
                    <label className="switch">
                        <input
                            type="checkbox"
                            name="status"
                            {...register("status")}
                        />
                        <span className="slider"></span>
                    </label>
                    {errors.status && (
                        <span className="text-red-600">
                            {errors.status.message}
                        </span>
                    )}
                </div>
                <div className="flex gap-3">
                    <button
                        className="bg-green-600 disabled:opacity-50 px-3 py-1 rounded-lg text-white"
                        disabled={isSubmitting}
                    >
                        {isSubmitting ? "Saving..." : "Save"}
                    </button>
                    <a
                        href="/products"
                        className="bg-red-600 px-3 py-1 rounded-lg text-white"
                    >
                        Cancel
                    </a>
                </div>
            </form>
            <Toaster position="top-right" />
        </div>
    );
}

const root = document.querySelector("#root");

if (!window.container) {
    window.container = ReactDOM.createRoot(root);
    window.container.render(<ProductDetail />);
}
