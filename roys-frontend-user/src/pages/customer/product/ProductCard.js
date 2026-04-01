import React, { useState } from 'react';
import { Col, Card, Button } from 'react-bootstrap';
import { useNavigate } from 'react-router-dom'; // Import useNavigate

const ProductCard = ({ title, description, image_url, price, discount, unitQuantity }) => {
  const navigate = useNavigate(); // Initialize navigate
  const [quantity, setQuantity] = useState(1);
  const [selectedWeight, setSelectedWeight] = useState('250gm');

  const handleIncrement = () => {
    setQuantity((prevQuantity) => prevQuantity + 1);
  };

  const handleDecrement = () => {
    setQuantity((prevQuantity) => (prevQuantity > 1 ? prevQuantity - 1 : 1));
  };

  const handleBuyNow = () => {
    // Navigate to the cart page
    navigate('/shop/cart');
  };

  const handleAddToCart = () => {
    // Navigate to the cart page
    navigate('/shop/cart');
  };

  const weights = ['250gm', '500gm', '1kg', '3kg']; // You can adjust the weights as needed

  return (
    <Col xs={12} sm={6} md={4} lg={3}>
      <Card className="shadow-lg h-100">
        <Card.Img variant="top" src={image_url} />
        <Card.Body>
          <Card.Title>{title}</Card.Title>
          <Card.Text>{description}</Card.Text>
          <Card.Text><strong>Price:</strong> ₹{price}</Card.Text>
          <Card.Text><span className="text-danger">(Discount:)</span> {discount}</Card.Text>
          <Card.Text><strong>quantity:</strong> {unit_quantity}</Card.Text>
          <div className="mb-3">
            {weights.map((weight) => (
              <Button
                key={weight}
                variant={selectedWeight === weight ? 'primary' : 'light'}
                onClick={() => setSelectedWeight(weight)}
                className="me-2"
              >
                {weight}
              </Button>
            ))}
          </div>
          <div className="d-flex align-items-center justify-content-between mb-3">
            <Button variant="outline-danger" onClick={handleDecrement} size="lg">
              -
            </Button>
            <span className="badge bg-danger">{quantity}</span>
            <Button variant="outline-danger" onClick={handleIncrement} size="lg">
              +
            </Button>
          </div>
          <div className="row g-2">
            <div className="col">
              <Button variant="primary" onClick={handleBuyNow} className="w-100">
                Buy Now
              </Button>
            </div>
            <div className="col">
              <Button variant="success" onClick={handleAddToCart} className="w-100">
                Add to Cart
              </Button>
            </div>
          </div>
        </Card.Body>
      </Card>
    </Col>
  );
};

export default ProductCard;
