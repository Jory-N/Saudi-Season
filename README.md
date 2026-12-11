# Saudi-Season
We used display: inline-flex on .homepage. cards container to align the card elements horizontally in a flexible layout while keeping the container itself inline-level. 
https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Flexbox

We used float: left and float: right on the navigation arrows to shift the previous button to the left side and the next button to the right side of the container so that content flows around them.
https://developer.mozilla.org/en-US/docs/Web/CSS/float

https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Flexbox

## Milestone 3 – GET and POST Methods

### GET Method

The GET method is used in `experiences.html` to search for recommended destinations based on the user's interests. The selected interest is sent to `search.php`, which processes the request and displays the recommended destinations.

GET was chosen because the operation retrieves information without modifying data, and the search parameter can appear in the URL.

### POST Method

The POST method is used in `plan.html` to submit the user's trip preferences, including the season, interests, trip duration, travel companions, and destination. The submitted data is processed by `plan.php` to display a personalized trip summary.

POST was chosen because it sends multiple form inputs in the request body without displaying them in the URL.

---

## Running the PHP and MySQL Features

The project includes PHP pages for managing destinations and activities using CRUD operations.

### Requirements
- XAMPP (Apache and MySQL)
- A web browser
- PHP and MySQL support

### 1. Place the Project in XAMPP
Copy the project folder `Saudi Seasonal Travel Guide` into the XAMPP `htdocs` directory.

Example:
`C:\xampp\htdocs\Saudi Seasonal Travel Guide`

### 2. Start XAMPP
1. Open XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.

### 3. Create and Import the Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a database named `saudi_by_season`.
3. Select the database.
4. Open the Import tab.
5. Choose the file `saudi_by_season.sql`.
6. Click Import or Go.

The database contains two tables:
- `destination`
- `activities`
- `users`
- `trip_plans`

### 4. Configure Database Connection
The PHP pages use `db.php` to connect to the database.

Create a `db.php` file in the project folder if it is not included, and configure the connection according to your local XAMPP settings.

The database name is `saudi_by_season`. Make sure the MySQL port, username, and password match your local configuration.

### 5. Run the Website
Open the homepage using the browser:

`http://localhost/Saudi%20Seasonal%20Travel%20Guide/HomePage.html`

### 6. Admin Panel
Open the Admin Panel:

`http://localhost/Saudi%20Seasonal%20Travel%20Guide/manage.php`

The Admin Panel provides access to:

- **Manage Destinations:** Add, view, update, and delete destinations.
- **Manage Activities:** Add, view, update, and delete activities.

### Troubleshooting
- Make sure Apache and MySQL are running.
- Make sure the database `saudi_by_season` has been created and imported.
- Check the database connection settings in `db.php`.
- Run PHP pages through `localhost`, not by opening them directly from the file system.
