import z from "zod";

export const createProductSchema = z.object({
    name: z.string().min(1, "Tên bắt buộc phải nhập"),
    price: z.string().min(1, "Giá bắt buộc phải nhập"),
    sale_price: z.string().optional(),
    description: z.string().min(1, "Mô tả bắt buộc phải nhập"),
    status: z.boolean()
}).refine(({ price, sale_price }) => {
    if (+sale_price >= +price) {
        return false
    }
    return true
}, {
    message: "Giá khuyến mãi phải nhỏ hơn giá gốc",
    path: ['sale_price']
})