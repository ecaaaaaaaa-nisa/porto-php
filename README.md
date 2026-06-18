# Personal Portfolio Website

A clean, responsive, and professionally designed personal portfolio website built with native PHP, HTML5, CSS3, and JavaScript. This project showcases the professional background, technological capabilities, academic records, and projects of Annisa Febrianti, an Information Technology student at Telkom University.

This website includes a fully functional contact form that persists submissions to a local JSON database and a secure messaging log dashboard to view and manage incoming inquiries.

## Features

- **Modular Architecture**: Built with a clean PHP template structure, separating reusable layouts (header, navbar, footer) from content pages.
- **Responsive Web Design**: Optimized stylesheets ensuring a smooth layout transition across mobile, tablet, and desktop viewports.
- **Capabilities Overview**: Outlines proficiency in UI/UX Design, Frontend Web Development, PHP/Laravel development, and Data Analytics.
- **Interactive Experience Timeline**: Highlights professional internships (such as at VINIX7), freelance projects, and organizational involvements.
- **Validated Contact Form**: Server-side and client-side validation of name, email, subject, and message.
- **Local Data Persistence**: Saves messages locally into a JSON structure, bypassing the immediate requirement for external database systems.
- **In-App Messaging Dashboard**: Simple administration log to read, review, and clear submissions securely.

## Technology Stack

- **Backend**: Native PHP (PHP 7.4+)
- **Frontend**: HTML5, CSS3 (Vanilla CSS with CSS Custom Properties/Variables), JavaScript (ES6)
- **Icons**: FontAwesome Icons (loaded via CDN)
- **Typography**: Outfit, Outfit Sans (loaded via Google Fonts)
- **Data Format**: JSON (JavaScript Object Notation)

## Directory Structure

```text
porto-nisa-php/
│
├── assets/                 # Static assets directory
│   ├── css/                # Custom CSS styling sheets
│   ├── images/             # Visual images and graphics (e.g., profile avatars)
│   └── js/                 # Custom JavaScript for animations and client-side logic
│
├── includes/               # Reusable PHP layouts
│   ├── footer.php          # Standard page footer
│   ├── header.php          # Main HTML document headers and metadata
│   └── navbar.php          # Navigation menus
│
├── data/                   # Dynamic storage directory (auto-created on submit)
│   └── messages.json       # Persisted message log (git-ignored)
│
├── index.php               # Home page with hero landing and general capabilities
├── about.php               # Profile biography, academics, and technical skill sets
├── experience.php          # Chronological timeline of careers and organizations
├── contact.php             # Functional contact form with validation and submit logic
├── messages.php            # Dashboard interface to view and manage messages
└── .gitignore              # Files and directories excluded from version control
```

## Setup and Running Locally

To run this project on a local machine, follow the instructions below.

### Prerequisites

Ensure you have a local web server environment installed (such as XAMPP, WAMP, or MAMP) which includes PHP.

- PHP version: 7.4 or higher
- Web Server: Apache

### Installation Steps

1. **Clone the Repository**

   Clone the code repository into your local web server document root (for example, inside the `htdocs` directory for XAMPP):

   ```bash
   git clone https://github.com/ecaaaaaaaa-nisa/porto-php.git
   ```

2. **Navigate to the Project Directory**

   Enter the cloned project folder:

   ```bash
   cd porto-php
   ```

3. **Start the Web Server**

   Start the Apache module from your local server panel (such as the XAMPP Control Panel).

4. **Access the Website**

   Open any modern web browser and navigate to the following URL:

   ```text
   http://localhost/porto-php
   ```

   Note: If you renamed the folder or have a custom port configured, adjust the URL accordingly.

## Contact Form Data Management

Messages submitted through the Contact page are automatically written to a file located at `data/messages.json`. The application validates that:
- Name is at least 2 characters.
- Email uses a valid format.
- Subject is at least 3 characters.
- Message is at least 10 characters.

To view the incoming messages directly on the web application, visit the `messages.php` page via your browser:
```text
http://localhost/porto-php/messages.php
```
You can clear all entries by selecting the clear action within the dashboard user interface.

## License

This project is licensed under the MIT License. See the LICENSE file for details.
