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

The POST method is used in `plan.html` to submit the user's trip preferences, including the season, interests, trip duration, travel companions, and destination. The submitted data is processed by `trip.php` to display a personalized trip summary.

POST was chosen because it sends multiple form inputs in the request body without displaying them in the URL.
