import { Link } from "react-router-dom";
import { Media, MediaGroup, Image, OverlineTitle } from "../../components";

function Logo() {
  return (
    <Link to="/" className="logo-link">
      <div className="logo-wrap1">
        {/* <Image src="/shop/images/ssp-logo-full.jpg" rounded /> */}
        <img src="/shop/images/elite-main1.png" rounded style={{ backgroundColor: "white" }}
        />
      </div>
    </Link>
  );
}

export default Logo;
