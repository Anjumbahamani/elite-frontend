import React, { useState, useEffect } from "react";
import { Container, Row, Col, Card, ListGroup } from "react-bootstrap";
import axios from "axios";
import Swal from "sweetalert2";
import Layout from "../../../../layout/default";
import { useNavigate, useParams } from "react-router-dom";

const UserDetailView = () => {
  const navigate = useNavigate();
    const { id } = useParams(); // Extract `id` from URL parameters
  const [userAddress, setAddress] = useState({
    address:"",
    phone_number:"",
    state_id: "",
    district_id: "",
    city_id: "",
    zone_id: "",
    billing_address: "",
    billing_same_as_shipping: false,
    shipping_phone_number: "",
    billing_phone_number: "",
    shipping_pincode: "",
    billing_pincode: "",
    billing_state_id: "",
    billing_district_id: "",
    billing_city_id: "",
  });

  useEffect(() => {
    console.log("User ID:", id); // Check if id is correct
    if (!id) {
      console.error("User ID is not available");
      return;
    }
  
    const fetchUserDetails = async () => {
      try {
        const authToken = localStorage.getItem("authToken");
        if (!authToken) {
          navigate("/shop/auths/login", { replace: true });
          return;
        }
            // debugger;
        const response = await axios.get(`${process.env.REACT_APP_HOST}api/address/${id}`, {
          headers: {
            Authorization: `Bearer ${authToken}`,
          },
        });
  
        const userAddress = response.data;
        setAddress({
        phone_number:userAddress.phone_number,
          state_id: userAddress.state_id,
          district_id: userAddress.district_id,
          city_id: userAddress.city_id,
          zone_id: userAddress.zone_id,
          address: userAddress.address,
          billing_address: userAddress.billing_address,
          billing_same_as_shipping: userAddress.billing_same_as_shipping,
          shipping_phone_number: userAddress.shipping_phone_number,
          shipping_pincode: userAddress.shipping_pincode,
          billing_pincode: userAddress.billing_pincode,
          billing_state_id: userAddress.billing_state_id,
          billing_district_id: userAddress.billing_district_id,
          billing_city_id: userAddress.billing_city_id,
        });
      } catch (error) {
        console.error("Error fetching user details:", error);
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Failed to load user details.",
        });
      }
    };
  
    fetchUserDetails();
  }, [id, navigate]); // Adding 'id' to dependencies to rerun when it changes
  

  const maskValue = (value) => {
    if (value.length === 12) {
      return value.replace(/(\d{4})(\d{4})(\d{4})/, "$1-****-****");
    } else if (value.length === 10) {
      return value.replace(/(\d{4})(\d{3})(\d{3})/, "$1-***-***");
    }
    return value;
  };

  return (
    <Layout title="User Address Details">
      <Container className="mt-4">
        <Row className="justify-content-md-center">
          <Col md={8}>
            <h3>User  Address Details</h3>
            <Card>
              <Card.Body>
                <ListGroup variant="flush">
                    <ListGroup.Item>
                        <strong>
                        Shipping Address: 
        
                        </strong>{userAddress.address}
                    </ListGroup.Item>


                    <ListGroup.Item>
                        <strong>
                        Phone Number: 
        
                        </strong>{userAddress.phone_number}
                    </ListGroup.Item>
                  <ListGroup.Item>
                    
                    <strong>State </strong> {userAddress.state_id}
                  </ListGroup.Item>
                  <ListGroup.Item>
                    <strong>City</strong> {userAddress.city_id}
                  </ListGroup.Item>
                  <ListGroup.Item>
                    <strong>District:</strong> {userAddress.district_id}
                  </ListGroup.Item>
                  <ListGroup.Item>
                    <strong>Zone:</strong> {userAddress.zone_id}
                  </ListGroup.Item>
                
                </ListGroup>
              </Card.Body>
            </Card>
          </Col>
        </Row>
      </Container>
    </Layout>
  );
};

export default UserDetailView;
