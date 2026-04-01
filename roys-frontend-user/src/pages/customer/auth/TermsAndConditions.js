import React from 'react';
import { Container, Row, Col, Card } from 'react-bootstrap';
import Layout from "../../../layout/default";

const TermsAndConditions = () => {
    return (
        <Layout title="Terms And Condition">
            <Container className="my-5">
                <Row className="justify-content-center">
                    <Col md={8}>
                        <Card className="shadow-lg border-0">
                            <Card.Body className="p-4">
                                <Card.Title className="text-center mb-4 display-6">Grocenetmart Terms and Conditions</Card.Title>
                                <Card.Text className="text-justify">
                                    <p className="mb-4">Please read these Terms and Conditions carefully before using our platform. By using our platform, you agree to be bound by these Terms and Conditions.</p>
                                    <h5 className="mb-3">Definitions</h5>
                                    <ul className="mb-4">
                                        <li><strong>"We" or "us"</strong> refers to Grocenetmart.</li>
                                        <li><strong>"You"</strong> refers to the user of our platform.</li>
                                        <li><strong>"Platform"</strong> refers to our website, mobile app, or any other digital platform we may use.</li>
                                    </ul>
                                    <h5 className="mb-3">Use of the Platform</h5>
                                    <ol className="mb-4">
                                        <li>You must be at least 18 years old to use our platform.</li>
                                        <li>You must provide accurate and complete information when creating an account or using our platform.</li>
                                        <li>You are responsible for maintaining the confidentiality of your account and password.</li>
                                        <li>You agree to use our platform only for lawful purposes and in compliance with all applicable laws and regulations.</li>
                                    </ol>
                                    <h5 className="mb-3">Products and Services</h5>
                                    <ol className="mb-4">
                                        <li>We offer various products and services on our platform, including but not limited to, online shopping, delivery services, and customer support.</li>
                                        <li>We reserve the right to modify or discontinue any product or service at any time without notice.</li>
                                    </ol>
                                    <h5 className="mb-3">Payment Terms</h5>
                                    <ol className="mb-4">
                                        <li>All payments must be made in the currency specified on our platform.</li>
                                        <li>We accept various payment methods, including but not limited to, credit cards, debit cards, and online payment services.</li>
                                        <li>You agree to pay all applicable taxes and fees associated with your use of our platform.</li>
                                    </ol>
                                    <h5 className="mb-3">Intellectual Property</h5>
                                    <ol className="mb-4">
                                        <li>All content on our platform, including but not limited to, text, images, and logos, is owned by us or our licensors.</li>
                                        <li>You agree not to reproduce, modify, or distribute any content on our platform without our prior written consent.</li>
                                    </ol>
                                    <h5 className="mb-3">Disclaimer of Warranties</h5>
                                    <ol className="mb-4">
                                        <li>Our platform is provided on an "as-is" and "as-available" basis.</li>
                                        <li>We disclaim all warranties, express or implied, including but not limited to, implied warranties of merchantability, fitness for a particular purpose, and non-infringement.</li>
                                    </ol>
                                    <h5 className="mb-3">Limitation of Liability</h5>
                                    <ol className="mb-4">
                                        <li>We will not be liable for any damages, including but not limited to, incidental, consequential, or punitive damages, arising out of or related to your use of our platform.</li>
                                        <li>Our liability for damages will be limited to the amount of fees you have paid to us.</li>
                                    </ol>
                                    <h5 className="mb-3">Termination</h5>
                                    <ol className="mb-4">
                                        <li>We reserve the right to terminate or suspend your account and access to our platform at any time without notice.</li>
                                        <li>Upon termination, you will no longer have access to our platform, and we may delete any content or data associated with your account.</li>
                                    </ol>
                                    <h5 className="mb-3">Governing Law</h5>
                                    <ol className="mb-4">
                                        <li>These Terms and Conditions will be governed by and construed in accordance with the laws of Hubballi Jurisdiction.</li>
                                        <li>Any disputes arising out of or related to these Terms and Conditions will be resolved through [insert dispute resolution process].</li>
                                    </ol>
                                    <h5 className="mb-3">Changes to Terms and Conditions</h5>
                                    <ol className="mb-4">
                                        <li>We reserve the right to modify or update these Terms and Conditions at any time without notice.</li>
                                        <li>Your continued use of our platform will be deemed acceptance of any changes to these Terms and Conditions.</li>
                                    </ol>
                                    <h5 className="mb-3">Contact Us</h5>
                                    <p>If you have any questions or concerns about these Terms and Conditions, please contact us at <a href="mailto:sspepvtltd10@gmail.com">sspepvtltd10@gmail.com</a>.</p>
                                    <p>By using our platform, you acknowledge that you have read, understood, and agreed to be bound by these Terms and Conditions.</p>
                                </Card.Text>
                            </Card.Body>
                        </Card>
                    </Col>
                </Row>
            </Container>
        </Layout>
    );
};

export default TermsAndConditions;
