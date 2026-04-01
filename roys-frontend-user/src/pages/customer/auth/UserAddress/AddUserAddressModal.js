import React, { useState, useEffect } from "react";
import { Modal, Form, Button, Row, Col } from "react-bootstrap";
import axios from "axios";
import {
    FaMapMarkerAlt,
    FaPhoneAlt,
    FaBuilding,
    FaCity,
    FaMapPin,
    FaGlobeAsia,
    FaExchangeAlt,
    FaCheckCircle
} from "react-icons/fa";

const AddUserAddressModal = ({ show, onHide, onSave }) => {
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
    });

    const [states, setStates] = useState([]);
    const [districts, setDistricts] = useState([]);
    const [cities, setCities] = useState([]);
    const [zones, setZones] = useState([]);
    const [loading, setLoading] = useState(false);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);

        if (!formData.address || !formData.billing_address) {
            alert("Please provide both Shipping and Billing addresses.");
            setLoading(false);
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
            const authToken = localStorage.getItem("authToken");
            await axios.post(
                `${process.env.REACT_APP_HOST}api/address`,
                formattedData,
                {
                    headers: {
                        Authorization: `Bearer ${authToken}`,
                    },
                }
            );
            onSave();
        } catch (error) {
            console.error("API Error:", error);
            alert("Failed to save address. Please try again.");
        } finally {
            setLoading(false);
        }
    };

    const fetchStates = async () => {
        try {
            const authToken = localStorage.getItem("authToken");
            const response = await axios.get(`${process.env.REACT_APP_HOST}api/states`, {
                headers: {
                    Authorization: `Bearer ${authToken}`,
                },
            });
            setStates(response.data);
        } catch (error) {
            console.error("Failed to load states:", error);
        }
    };

    const fetchDistricts = async (stateId) => {
        if (!stateId) {
            setDistricts([]);
            return;
        }
        try {
            const authToken = localStorage.getItem("authToken");
            const response = await axios.get(
                `${process.env.REACT_APP_HOST}api/state_districts?state_id=${stateId}`,
                {
                    headers: {
                        Authorization: `Bearer ${authToken}`,
                    },
                }
            );
            setDistricts(response.data.data || []);
        } catch (error) {
            console.error("Failed to fetch districts:", error);
        }
    };

    const fetchCities = async (districtId) => {
        if (!districtId) {
            setCities([]);
            return;
        }
        try {
            const authToken = localStorage.getItem("authToken");
            const response = await axios.get(
                `${process.env.REACT_APP_HOST}api/district_cities?district_id=${districtId}`,
                {
                    headers: {
                        Authorization: `Bearer ${authToken}`,
                    },
                }
            );
            setCities(response.data.data || []);
        } catch (error) {
            console.error("Failed to fetch cities:", error);
        }
    };

    const fetchZones = async (cityId) => {
        if (!cityId) {
            setZones([]);
            return;
        }
        try {
            const authToken = localStorage.getItem("authToken");
            const response = await axios.get(
                `${process.env.REACT_APP_HOST}api/city_zones?city_id=${cityId}`,
                {
                    headers: {
                        Authorization: `Bearer ${authToken}`,
                    },
                }
            );
            setZones(response.data.data || []);
        } catch (error) {
            console.error("Failed to fetch zones:", error);
        }
    };

    useEffect(() => {
        fetchStates();
    }, []);

    useEffect(() => {
        fetchDistricts(formData.state_id);
    }, [formData.state_id]);

    useEffect(() => {
        fetchCities(formData.district_id);
    }, [formData.district_id]);

    useEffect(() => {
        fetchZones(formData.city_id);
    }, [formData.city_id]);

    const handleChange = (e) => {
        setFormData({ ...formData, [e.target.name]: e.target.value });
    };

    return (
        <Modal show={show} onHide={onHide} size="lg" centered>
            <Modal.Header closeButton>
                <Modal.Title>Add Address Details</Modal.Title>
            </Modal.Header>
            <Modal.Body>
                <Form onSubmit={handleSubmit}>
                    <h5 className="text-success mb-3">
                        <FaMapMarkerAlt className="me-2" />
                        Shipping Address
                    </h5>

                    <Form.Group className="mb-3">
                        <Form.Label><FaBuilding className="me-2" />Address</Form.Label>
                        <Form.Control
                            type="text"
                            name="address"
                            value={formData.address}
                            onChange={handleChange}
                            required
                        />
                    </Form.Group>

                    <Form.Group className="mb-3">
                        <Form.Label><FaPhoneAlt className="me-2" />Phone Number</Form.Label>
                        <Form.Control
                            type="text"
                            name="shipping_phone_number"
                            value={formData.shipping_phone_number || ""}
                            onChange={handleChange}
                            required
                        />
                    </Form.Group>

                    <Form.Group className="mb-3">
                        <Form.Label><FaMapPin className="me-2" />Pincode</Form.Label>
                        <Form.Control
                            type="text"
                            name="shipping_pincode"
                            value={formData.shipping_pincode || ""}
                            onChange={handleChange}
                            required
                        />
                    </Form.Group>

                    <Row className="mb-3">
                        <Col>
                            <Form.Group>
                                <Form.Label><FaGlobeAsia className="me-2" />State</Form.Label>
                                <Form.Select
                                    name="state_id"
                                    value={formData.state_id}
                                    onChange={handleChange}
                                    required
                                >
                                    <option value="">Select State</option>
                                    {states.map((state) => (
                                        <option key={state.id} value={state.id}>{state.name}</option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>
                        <Col>
                            <Form.Group>
                                <Form.Label><FaMapMarkerAlt className="me-2" />District</Form.Label>
                                <Form.Select
                                    name="district_id"
                                    value={formData.district_id}
                                    onChange={handleChange}
                                    required
                                >
                                    <option value="">Select District</option>
                                    {districts.map((district) => (
                                        <option key={district.id} value={district.id}>{district.name}</option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>
                    </Row>

                    <Row className="mb-3">
                        <Col>
                            <Form.Group>
                                <Form.Label><FaCity className="me-2" />City</Form.Label>
                                <Form.Select
                                    name="city_id"
                                    value={formData.city_id}
                                    onChange={handleChange}
                                    required
                                >
                                    <option value="">Select City</option>
                                    {cities.map((city) => (
                                        <option key={city.id} value={city.id}>{city.name}</option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>
                        <Col>
                            <Form.Group>
                                <Form.Label><FaMapPin className="me-2" />Zone</Form.Label>
                                <Form.Select
                                    name="zone_id"
                                    value={formData.zone_id}
                                    onChange={handleChange}
                                    required
                                >
                                    <option value="">Select Zone</option>
                                    {zones.map((zone) => (
                                        <option key={zone.id} value={zone.id}>{zone.name}</option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>
                    </Row>

                    <Form.Check
                        type="checkbox"
                        label="Billing address is same as shipping address"
                        name="billing_same_as_shipping"
                        className="mb-3"
                        checked={formData.billing_same_as_shipping}
                        onChange={(e) =>
                            setFormData({
                                ...formData,
                                billing_same_as_shipping: e.target.checked,
                                billing_address: e.target.checked ? formData.address : "",
                                billing_phone_number: e.target.checked ? formData.shipping_phone_number : "",
                                billing_pincode: e.target.checked ? formData.shipping_pincode : "",
                                billing_state_id: e.target.checked ? formData.state_id : "",
                                billing_district_id: e.target.checked ? formData.district_id : "",
                                billing_city_id: e.target.checked ? formData.city_id : "",
                                billing_zone_id: e.target.checked ? formData.zone_id : "",
                            })
                        }
                    />

                    {!formData.billing_same_as_shipping && (
                        <>
                            <h5 className="text-info mt-4 mb-3">
                                <FaExchangeAlt className="me-2" />
                                Billing Address
                            </h5>

                            <Form.Group className="mb-3">
                                <Form.Label><FaBuilding className="me-2" />Address</Form.Label>
                                <Form.Control
                                    type="text"
                                    name="billing_address"
                                    value={formData.billing_address}
                                    onChange={handleChange}
                                    required
                                />
                            </Form.Group>

                            <Form.Group className="mb-3">
                                <Form.Label><FaPhoneAlt className="me-2" />Phone Number</Form.Label>
                                <Form.Control
                                    type="text"
                                    name="billing_phone_number"
                                    value={formData.billing_phone_number || ""}
                                    onChange={handleChange}
                                    required
                                />
                            </Form.Group>

                            <Form.Group className="mb-3">
                                <Form.Label><FaMapPin className="me-2" />Pincode</Form.Label>
                                <Form.Control
                                    type="text"
                                    name="billing_pincode"
                                    value={formData.billing_pincode || ""}
                                    onChange={handleChange}
                                    required
                                />
                            </Form.Group>

                            <Row className="mb-3">
                                <Col>
                                    <Form.Group>
                                        <Form.Label><FaGlobeAsia className="me-2" />State</Form.Label>
                                        <Form.Select
                                            name="billing_state_id"
                                            value={formData.billing_state_id}
                                            onChange={handleChange}
                                            required
                                        >
                                            <option value="">Select State</option>
                                            {states.map((state) => (
                                                <option key={state.id} value={state.id}>{state.name}</option>
                                            ))}
                                        </Form.Select>
                                    </Form.Group>
                                </Col>
                                <Col>
                                    <Form.Group>
                                        <Form.Label><FaMapMarkerAlt className="me-2" />District</Form.Label>
                                        <Form.Select
                                            name="billing_district_id"
                                            value={formData.billing_district_id}
                                            onChange={handleChange}
                                            required
                                        >
                                            <option value="">Select District</option>
                                            {districts.map((district) => (
                                                <option key={district.id} value={district.id}>{district.name}</option>
                                            ))}
                                        </Form.Select>
                                    </Form.Group>
                                </Col>
                            </Row>

                            <Row>
                                <Col>
                                    <Form.Group>
                                        <Form.Label><FaCity className="me-2" />City</Form.Label>
                                        <Form.Select
                                            name="billing_city_id"
                                            value={formData.billing_city_id}
                                            onChange={handleChange}
                                            required
                                        >
                                            <option value="">Select City</option>
                                            {cities.map((city) => (
                                                <option key={city.id} value={city.id}>{city.name}</option>
                                            ))}
                                        </Form.Select>
                                    </Form.Group>
                                </Col>
                                <Col>
                                    <Form.Group>
                                        <Form.Label><FaMapPin className="me-2" />Zone</Form.Label>
                                        <Form.Select
                                            name="billing_zone_id"
                                            value={formData.billing_zone_id}
                                            onChange={handleChange}
                                            required
                                        >
                                            <option value="">Select Zone</option>
                                            {zones.map((zone) => (
                                                <option key={zone.id} value={zone.id}>{zone.name}</option>
                                            ))}
                                        </Form.Select>
                                    </Form.Group>
                                </Col>
                            </Row>
                        </>
                    )}
                </Form>
            </Modal.Body>
            <Modal.Footer>
                <Button variant="secondary" onClick={onHide}>
                    Close
                </Button>
                <Button variant="primary" onClick={handleSubmit} disabled={loading}>
                    {loading ? 'Saving...' : 'Save Address'}
                </Button>
            </Modal.Footer>
        </Modal>
    );
};

export default AddUserAddressModal;