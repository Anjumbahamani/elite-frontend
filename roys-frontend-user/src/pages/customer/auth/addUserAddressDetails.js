import React, { useState, useEffect } from "react";
import { Form, Button, Container, Row, Col } from "react-bootstrap";
import axios from "axios";
import Swal from "sweetalert2";
import Layout from "../../../../layout/default";
import { useNavigate } from "react-router-dom";

const AddUserAddressDetails = () => {
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    state_id: "",
    district_id: "",
    city_id: "",
    zone_id: "",
    address: "",
    billing_address: "",
    billing_same_as_shipping: false,
    shipping_phone_number: "",
    billing_phone_number: "",
    shipping_pincode: "",
    billing_pincode: "",
    billing_state_id: "",
    billing_district_id: "",
    billing_city_id: "",
    billing_zone_id: "",
  });

  const [states, setStates] = useState([]);
  const [districts, setDistricts] = useState([]);
  const [cities, setCities] = useState([]);
  const [zones, setZones] = useState([]);
  const authToken = localStorage.getItem("authToken");

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!formData.address || !formData.billing_address) {
      Swal.fire({
        icon: "error",
        title: "Invalid Input",
        text: "Please provide both shipping and billing addresses.",
      });
      return;
    }

    const formattedData = {
      billing_address: {
        address: formData.billing_address,
        phone_number: formData.billing_phone_number,
        state_id: formData.billing_state_id,
        district_id: formData.billing_district_id,
        city_id: formData.billing_city_id,
        pincode: formData.billing_pincode,
        ...(formData.billing_zone_id ? { zone_id: formData.billing_zone_id } : {}),
      },
      shipping_address: {
        address: formData.address,
        phone_number: formData.shipping_phone_number,
        state_id: formData.state_id,
        district_id: formData.district_id,
        city_id: formData.city_id,
        pincode: formData.shipping_pincode,
        ...(formData.zone_id ? { zone_id: formData.zone_id } : {}),
      },
    };

    try {
      const response = await axios.post(
        `${process.env.REACT_APP_HOST}api/address`,
        formattedData,
        {
          headers: {
            Authorization: `Bearer ${authToken}`,
          },
        }
      );
      Swal.fire("Success!", "Registration successful!", "success");
      navigate("/shop");
    } catch (error) {
      console.error("API Error:", error);
      let errorMessage = "Registration failed. Please try again.";

      if (error.response && error.response.data) {
        if (error.response.data.errors) {
          const validationErrors = Object.values(error.response.data.errors)
            .flat()
            .join(" ");
          errorMessage = validationErrors;
        }
      }

      Swal.fire("Error!", errorMessage, "error");
    }
  };

  useEffect(() => {
    axios
      .get(`${process.env.REACT_APP_HOST}api/states`, {
        headers: {
          Authorization: `Bearer ${authToken}`,
        },
      })
      .then((response) => setStates(response.data))
      .catch(() =>
        Swal.fire("warning!", "Failed to load states, please login again", "error")
      );
  }, []);

  useEffect(() => {
    if (formData.state_id) {
      axios
        .get(
          `${process.env.REACT_APP_HOST}api/state_districts?state_id=${formData.state_id}`,
          {
            headers: {
              Authorization: `Bearer ${authToken}`,
            },
          }
        )
        .then((response) => setDistricts(response.data.data || []))
        .catch(() => Swal.fire("Error!", "Failed to fetch districts.", "error"));
    } else {
      setDistricts([]);
      setCities([]);
      setZones([]);
    }
  }, [formData.state_id]);

  useEffect(() => {
    if (formData.district_id) {
      axios
        .get(
          `${process.env.REACT_APP_HOST}api/district_cities?district_id=${formData.district_id}`,
          {
            headers: {
              Authorization: `Bearer ${authToken}`,
            },
          }
        )
        .then((response) => setCities(response.data.data || []))
        .catch(() => Swal.fire("Error!", "Failed to fetch cities.", "error"));
    } else {
      setCities([]);
      setZones([]);
    }
  }, [formData.district_id]);

  useEffect(() => {
    if (formData.city_id) {
      axios
        .get(
          `${process.env.REACT_APP_HOST}api/city_zones?city_id=${formData.city_id}`,
          {
            headers: {
              Authorization: `Bearer ${authToken}`,
            },
          }
        )
        .then((response) => {
          const zonesData = response.data.data || [];
          setZones(zonesData);
          if (zonesData.length === 0) {
            setFormData((prevData) => ({
              ...prevData,
              zone_id: "",
            }));
          }
        })
        .catch((error) => {
          console.error(error);
        });
    } else {
      setZones([]);
    }
  }, [formData.city_id]);

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleBillingSameAsShipping = (e) => {
    const { checked } = e.target;

    setFormData({
      ...formData,
      billing_same_as_shipping: checked,
      billing_address: checked ? formData.address : "",
      billing_phone_number: checked ? formData.shipping_phone_number : "",
      billing_pincode: checked ? formData.shipping_pincode : "",
      billing_state_id: checked ? formData.state_id : "",
      billing_district_id: checked ? formData.district_id : "",
      billing_city_id: checked ? formData.city_id : "",
      billing_zone_id: checked ? formData.zone_id : "",
    });

    if (!checked) {
      setFormData((prevData) => ({
        ...prevData,
        billing_state_id: "",
        billing_district_id: "",
        billing_city_id: "",
        billing_zone_id: "",
      }));
    }
  };

  const handleShippingPhoneNumberChange = (e) => {
    const value = e.target.value;
    setFormData({ ...formData, shipping_phone_number: value });

    if (formData.billing_same_as_shipping) {
      setFormData((prevData) => ({
        ...prevData,
        billing_phone_number: value,
      }));
    }
  };

  return (
    <Layout title="Distributor Registration">
      <Container className="mt-4">
        <Row className="justify-content-md-center">
          <Col md={8}>
            <h3>Add Address Details</h3>
            <Form>
              {/* Shipping Address */}
              <Form.Group>
                <Form.Label>Shipping Address</Form.Label>
                <Form.Control
                  type="text"
                  name="address"
                  value={formData.address}
                  onChange={handleChange}
                  required
                />
              </Form.Group>
              <Form.Group>
                <Form.Label>Phone Number</Form.Label>
                <Form.Control
                  type="text"
                  name="shipping_phone_number"
                  value={formData.shipping_phone_number || ""}
                  onChange={handleShippingPhoneNumberChange}
                  required
                />
              </Form.Group>
              <Form.Group>
                <Form.Label>Pincode</Form.Label>
                <Form.Control
                  type="text"
                  name="shipping_pincode"
                  value={formData.shipping_pincode || ""}
                  onChange={handleChange}
                  required
                />
              </Form.Group>
              <Form.Group>
                <Form.Label>State</Form.Label>
                <Form.Select
                  name="state_id"
                  value={formData.state_id}
                  onChange={handleChange}
                  required
                >
                  <option value="">Select State</option>
                  {states.map((state) => (
                    <option key={state.id} value={state.id}>
                      {state.name}
                    </option>
                  ))}
                </Form.Select>
              </Form.Group>
              <Form.Group>
                <Form.Label>District</Form.Label>
                <Form.Select
                  name="district_id"
                  value={formData.district_id}
                  onChange={handleChange}
                  required
                >
                  <option value="">Select District</option>
                  {districts.map((district) => (
                    <option key={district.id} value={district.id}>
                      {district.name}
                    </option>
                  ))}
                </Form.Select>
              </Form.Group>
              <Form.Group>
                <Form.Label>City</Form.Label>
                <Form.Select
                  name="city_id"
                  value={formData.city_id}
                  onChange={handleChange}
                  required
                >
                  <option value="">Select City</option>
                  {cities.map((city) => (
                    <option key={city.id} value={city.id}>
                      {city.name}
                    </option>
                  ))}
                </Form.Select>
              </Form.Group>

              {zones.length > 0 && (
                <Form.Group>
                  <Form.Label>Zone</Form.Label>
                  <Form.Select
                    name="zone_id"
                    value={formData.zone_id}
                    onChange={handleChange}
                    required
                  >
                    <option value="">Select Zone</option>
                    {zones.map((zone) => (
                      <option key={zone.id} value={zone.id}>
                        {zone.name}
                      </option>
                    ))}
                  </Form.Select>
                </Form.Group>
              )}

              {/* Billing Address */}
              <Form.Check
                type="checkbox"
                label="Billing address is same as shipping address"
                name="billing_same_as_shipping"
                checked={formData.billing_same_as_shipping}
                onChange={handleBillingSameAsShipping}
              />

              {!formData.billing_same_as_shipping && (
                <>
                  <Form.Group>
                    <Form.Label>Billing Address</Form.Label>
                    <Form.Control
                      type="text"
                      name="billing_address"
                      value={formData.billing_address}
                      onChange={handleChange}
                      required
                    />
                  </Form.Group>
                  <Form.Group>
                    <Form.Label>Billing Phone Number</Form.Label>
                    <Form.Control
                      type="text"
                      name="billing_phone_number"
                      value={formData.billing_phone_number || ""}
                      onChange={handleChange}
                      required
                    />
                  </Form.Group>
                  <Form.Group>
                    <Form.Label>Billing Pincode</Form.Label>
                    <Form.Control
                      type="text"
                      name="billing_pincode"
                      value={formData.billing_pincode || ""}
                      onChange={handleChange}
                      required
                    />
                  </Form.Group>
                  <Form.Group>
                    <Form.Label>Billing State</Form.Label>
                    <Form.Select
                      name="billing_state_id"
                      value={formData.billing_state_id}
                      onChange={handleChange}
                      required
                    >
                      <option value="">Select State</option>
                      {states.map((state) => (
                        <option key={state.id} value={state.id}>
                          {state.name}
                        </option>
                      ))}
                    </Form.Select>
                  </Form.Group>
                  <Form.Group>
                    <Form.Label>Billing District</Form.Label>
                    <Form.Select
                      name="billing_district_id"
                      value={formData.billing_district_id}
                      onChange={handleChange}
                      required
                    >
                      <option value="">Select District</option>
                      {districts.map((district) => (
                        <option key={district.id} value={district.id}>
                          {district.name}
                        </option>
                      ))}
                    </Form.Select>
                  </Form.Group>
                  <Form.Group>
                    <Form.Label>Billing City</Form.Label>
                    <Form.Select
                      name="billing_city_id"
                      value={formData.billing_city_id}
                      onChange={handleChange}
                      required
                    >
                      <option value="">Select City</option>
                      {cities.map((city) => (
                        <option key={city.id} value={city.id}>
                          {city.name}
                        </option>
                      ))}
                    </Form.Select>
                  </Form.Group>

                  {zones.length > 0 && (
                    <Form.Group>
                      <Form.Label>Billing Zone</Form.Label>
                      <Form.Select
                        name="billing_zone_id"
                        value={formData.billing_zone_id}
                        onChange={handleChange}
                        required
                      >
                        <option value="">Select zone</option>
                        {zones.map((zone) => (
                          <option key={zone.id} value={zone.id}>
                            {zone.name}
                          </option>
                        ))}
                      </Form.Select>
                    </Form.Group>
                  )}
                </>
              )}

              <Button variant="success" onClick={handleSubmit} className="mt-3 ms-2">
                Submit
              </Button>
            </Form>
          </Col>
        </Row>
      </Container>
    </Layout>
  );
};

export default AddUserAddressDetails;
