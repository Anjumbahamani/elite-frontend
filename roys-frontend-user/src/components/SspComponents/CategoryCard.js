import React from 'react';
import { Col, Card } from 'react-bootstrap';
import { useNavigate } from 'react-router-dom';

const CategoryCard = ({ title, description, image_url, category_id }) => {
    const navigate = useNavigate();

    const handleClick = () => {
        localStorage.setItem('selectedCategoryId', category_id);
        navigate(`/product-list/${category_id}`); // Updated route to match the parameter name
    };

    const fullImageUrl = `${process.env.REACT_APP_HOST}storage/${image_url}`;

    return (
        <Col xs={6} sm={6} md={4} lg={3} className="p-1">
            <Card
                className="shadow-lg h-100"
                onClick={handleClick} // Attach the navigation function here
                style={{ cursor: 'pointer' }}
            >
                <Card.Img
                    variant="top"
                    src={fullImageUrl}
                    style={{
                        width: '100%',
                        aspectRatio: '1',
                        objectFit: 'contain',
                        padding: '1rem',
                    }}
                />
                <Card.Body style={{ padding: '0 1rem 0.5rem' }}>
                    <Card.Title style={{ fontWeight: 'bold', fontSize: '1.2rem' }}>{title}</Card.Title>
                    <Card.Text style={{ color: '#555', fontSize: '0.95rem', margin: '3px' }}>
                        {description}
                    </Card.Text>
                </Card.Body>
            </Card>
        </Col>
    );
};

export default CategoryCard;
