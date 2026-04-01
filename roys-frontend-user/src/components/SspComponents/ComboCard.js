// ComboCard.js
import React from 'react';
import { Card, Button, Col } from 'react-bootstrap';

const ComboCard = ({ title, description, price, image_url, combo_id }) => (
  <Col xs={12} md={6} lg={4}>
    <Card className="combo-card">
      <Card.Img variant="top" src={image_url || 'default-image-url.jpg'} alt={title} />
      <Card.Body>
        <Card.Title>{title}</Card.Title>
        <Card.Text className="combo-description">
          {description}
        </Card.Text>
        <Card.Title>{price}</Card.Title>
        <Button variant="primary" href={`/shop/combo/${combo_id}`}>View Details</Button>
        </Card.Body>
    </Card>
  </Col>
);

export default ComboCard;
