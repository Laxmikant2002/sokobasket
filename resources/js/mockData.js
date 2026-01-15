// Mock data for demo purposes
export const mockProducts = [
  {
    id: 1,
    name: 'iPhone 15 Pro',
    price: 999,
    image: '/images/products/iphone15.jpg',
    category: 'Electronics',
    description: 'Latest iPhone with advanced features',
    in_stock: true,
    rating: 4.8
  },
  {
    id: 2,
    name: 'Samsung Galaxy S24',
    price: 899,
    image: '/images/products/galaxy-s24.jpg',
    category: 'Electronics',
    description: 'Powerful Android smartphone',
    in_stock: true,
    rating: 4.6
  },
  {
    id: 3,
    name: 'MacBook Air M3',
    price: 1299,
    image: '/images/products/macbook-air.jpg',
    category: 'Laptops',
    description: 'Lightweight laptop with M3 chip',
    in_stock: true,
    rating: 4.9
  },
  {
    id: 4,
    name: 'Nike Air Max',
    price: 129,
    image: '/images/products/nike-airmax.jpg',
    category: 'Footwear',
    description: 'Comfortable running shoes',
    in_stock: true,
    rating: 4.5
  },
  {
    id: 5,
    name: 'Sony WH-1000XM5',
    price: 349,
    image: '/images/products/sony-headphones.jpg',
    category: 'Electronics',
    description: 'Premium noise-canceling headphones',
    in_stock: true,
    rating: 4.7
  }
];

export const mockCategories = [
  { id: 1, name: 'Electronics', slug: 'electronics' },
  { id: 2, name: 'Laptops', slug: 'laptops' },
  { id: 3, name: 'Clothing', slug: 'clothing' },
  { id: 4, name: 'Footwear', slug: 'footwear' },
  { id: 5, name: 'Home & Garden', slug: 'home-garden' }
];

export const mockSettings = {
  site_name: 'Sokobasket Demo',
  currency: 'USD',
  currency_symbol: '$'
};