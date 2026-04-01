import Card from "react-bootstrap/Card";
import React from "react";

const ComboCategoryCard = ({ title, image_url, onImageClick, isFullTitleVisible, toggleTitleVisibility }) => {
  return (
    <Card style={{ margin: "auto" }} className="responsive-card">
      <Card.Img
        className="category-img"
        variant="top"
        src={image_url || "default-image.jpg"}
        alt={title}
        onClick={onImageClick}
        style={{
          width: "200px",
          height: "150px",
          objectFit: "cover", // Ensures the image covers the area while maintaining aspect ratio
          cursor: "pointer",
        }}
      />
      <Card.Body>
        <Card.Title
          className={isFullTitleVisible ? "full" : ""}
          onClick={toggleTitleVisibility}
          style={{ cursor: "pointer" }}
        >
          {isFullTitleVisible ? title : `${title.substring(0, 20)}`}
        </Card.Title>
      </Card.Body>
    </Card>

  );
};

export default ComboCategoryCard;
