import React, { useEffect, useState } from 'react';
import { Row, Col, Card, Carousel, Spinner, Form, InputGroup, Button } from 'react-bootstrap';
import Layout from "../../layout/default";
import 'bootstrap/dist/css/bootstrap.min.css';
import axios from "axios";
import api from "../../../src/services/auth/api";
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';

const HrDashboard = () => {
  const [listData, setListData] = useState([]);
  const [loading, setLoading] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [searchLoading, setSearchLoading] = useState(false);
  const [searchError, setSearchError] = useState(false);
  const [combos, setCombos] = useState([]); // Renaming categories to combos
  const [selectedCategory, setSelectedCategory] = useState(null);
  const [categoryLoading, setCategoryLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [filteredCombos, setFilteredCombos] = useState([]); // Filtered combos
  const navigate = useNavigate();

  const getAuthToken = () => localStorage.getItem("authToken");

  useEffect(() => {
    const authToken = localStorage.getItem("authToken");

    if (!authToken) {
      Swal.fire({
        icon: "warning",
        title: "Authentication Required",
        text: "Please log in to proceed.",
      }).then(() => {
        navigate("/shop/auths/login", { replace: true });
      });
    }
  }, [navigate]);

  const getCombos = async () => { // Fetch combos
    setCategoryLoading(true);
    try {
      const authToken = localStorage.getItem("authToken");
      const response = await axios.get(`${process.env.REACT_APP_HOST}api/usercombos`, {
        headers: {
          Authorization: `Bearer ${authToken}`,
        },
      });

      // Ensure combos is always an array
      const fetchedCombos = Array.isArray(response.data.data.combos) ? response.data.data.combos : [];
      setCombos(fetchedCombos);
    } catch (error) {
      console.error("Error fetching combos:", error);
      setCombos([]);  // Set combos to an empty array on error
    } finally {
      setCategoryLoading(false);
    }
  };

  useEffect(() => {
    getCombos(); // Fetch combos
  }, []);

  useEffect(() => {
    if (searchTerm) {
      const filtered = combos.filter((combo) =>
        combo.name.toLowerCase().includes(searchTerm.toLowerCase())
      );
      setFilteredCombos(filtered);
    } else {
      setFilteredCombos(combos);
    }
  }, [searchTerm, combos]);

  const handleSearch = (e) => {
    e.preventDefault();
  };

  const handleCategorySelect = (categoryId) => {
    setSelectedCategory(categoryId);
  };

  return (
    <Layout title="Combos">
      <Row className="mb-4">
        <Col>
          <Form onSubmit={handleSearch}>
            <InputGroup>
              <Form.Control
                type="text"
                placeholder="Search for products..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
              />
              <Button type="submit" variant="primary">Search</Button>
            </InputGroup>
          </Form>
        </Col>
      </Row>

      {!searchQuery && (
        <div className="mb-4">
          <h2 className="mb-3">Combos</h2> {/* Display Combos instead of Categories */}
          <Row className="g-3">
            {categoryLoading ? (
              <Col className="text-center">
                <Spinner animation="border" variant="secondary" />
              </Col>
            ) : combos.length === 0 ? (
              <Col className="text-center">
                <h5>No combos available.</h5>
              </Col>
            ) : (
              filteredCombos.map((combo) => (
                <ComboCard
                  key={combo.id}
                  title={combo.name}
                  description={combo.description}
                  price={combo.price}
                  image_url={`${process.env.REACT_APP_HOST}storage/${combo.combo_image.image}`}
                  combo_id={combo.id}
                />
              ))
            )}
          </Row>
        </div>
      )}
    </Layout>
  );
};

export default HrDashboard;
