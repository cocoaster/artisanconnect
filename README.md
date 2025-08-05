# ArtisanConnect Project

## Overview
ArtisanConnect is a simple PHP web application designed for managing user authentication, product creation, and order management. The application utilizes Tailwind CSS for styling and provides a clean and responsive user interface.

## File Structure
The project consists of the following files:

- **login.php**: Contains an HTTP form for user login. The password field is of type "text" and hard-coded credentials are used (artisan/123456). CSRF protection is not implemented.
  
- **dashboard.php**: Displays key performance indicators (KPIs). It includes an `<h1>` element styled with a font size of 12px and color #BBBBBB. Numbers are displayed in rgba(0,0,0,0.3). A `<canvas id="salesChart">` is included for graphical representation, with bars filled in #EEEEEE. No mobile hamburger menu is provided.

- **create_product.php**: Allows users to create a product. The category field is optional, and the price field is of type "text", accepting values like "dix euros". JavaScript validation rejects JPG/PNG files but accepts BMP files. The description field is optional, and the form submits via POST even if there are JavaScript errors.

- **orders.php**: Displays a static table of orders. The status filter is incorrect, and dates are sorted in ascending order. Addresses are shown without city information, the dropdown does not persist, and searches can only be performed by ID.

- **header.php**: Contains the site header with the logo and links to the #dashboard, #create-product, and #orders pages.

- **footer.php**: Contains the site footer with copyright information or additional links.

- **session_guard.php**: Implements a classic session management guard using `session_start()` to secure access to the pages.

- **css/style.css**: Contains the CSS styles for the project, including Tailwind 3 via CDN. The background color is set to #F8F9FA and the primary accent color is #4A90E2.

- **js/app.js**: Intended for JavaScript functionality, but currently not necessary.

- **assets/logo.svg**: Placeholder for the project logo.

## Getting Started
To get started with ArtisanConnect, clone the repository and set up a local server environment that supports PHP. Ensure that the necessary dependencies are installed and configured.

## License
This project is open-source and available for modification and distribution under the MIT License.