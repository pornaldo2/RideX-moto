# RideX Motorental

RideX Motorental is a beginner-level motorcycle rental website made for a BSIS web development course project. Visitors can view motorcycles, search the motorcycle list, and send a sample booking request. The project uses PHP and a JSON file for saving bookings; it does not use a SQL database.

## Website pages

- **Home (`index.php`)** - introduces the RideX Motorental website.
- **About Us (`about.php`)** - explains the purpose of the sample rental service.
- **Motorcycles (`motorcycles.php`)** - shows the motorcycle list, prices, and a search form.
- **Booking (`booking.php`)** - accepts booking details through a POST form and saves a valid request.
- **Contact (`contact.php`)** - shows the contact information section. Replace the sample details before presenting.

Each navigation item opens a separate PHP page.

## Technologies and lesson connections

| Lesson / technology | How it is used in RideX |
|---|---|
| HTML Fundamentals | Page structure, headings, links, images/icons, labels, inputs, select lists, and forms. |
| CSS Fundamentals | External `style.css`, element/class/ID selectors, grouped selectors, colors, backgrounds, typography, borders, box model, `px`, `%`, `rem`, pseudo-classes, Flexbox, and a responsive media query. |
| JavaScript Basics | `const` and `let`, string and number values, `Number()`, an `if / else` condition, a `for` loop, reusable function, and `addEventListener()` for form events. JavaScript checks required fields and displays a rental estimate. |
| PHP GET and POST | `motorcycles.php` reads `$_GET` to search the motorcycle list. `booking.php` reads `$_GET` to receive a selected motorcycle and uses `$_POST` to process a booking form. |
| PHP Arrays | An indexed array stores the motorcycle records. Each motorcycle uses an associative array with keys such as `name`, `price`, and `description`. A `foreach` loop displays the cards. Booking details are also placed in an associative array. |
| PHP OOP | `classes/Booking.php` contains a `Booking` class, a private property, a constructor, and an `addBooking()` method. `booking.php` creates a Booking object and calls its method. |
| JSON | Booking records are saved in `data/bookings.json`, so the project can demonstrate saving data without a SQL database. |

## GET and POST examples

- Try `motorcycles.php?search=Honda` to search the motorcycle list using GET.
- Click **Rent Now** on a motorcycle card. Its name is passed to the Booking page using GET.
- Submit the Booking form. The form uses POST because it creates a booking record.
- Do not put passwords or private information in a GET URL. GET is used here only for search and selecting a motorcycle.

## PHP OOP explanation

- **Class:** `Booking` is the blueprint for the booking object.
- **Property:** `$file` stores the JSON file path. It is private so outside code cannot change it directly.
- **Constructor:** `__construct()` receives the file path and prepares the data folder/file.
- **Object:** `$booking = new Booking("data/bookings.json")` creates a Booking object.
- **Method:** `addBooking()` adds a booking array to the JSON file and returns true or false.
- **`$this`:** refers to the current object. For example, `$this->file` accesses that object's file property.

## Run using XAMPP

1. Extract the project ZIP.
2. Copy the `RideX_Motorental_PHP_OOP` folder into `C:\xampp\htdocs`.
3. Start **Apache** in XAMPP.
4. Open `http://localhost/RideX_Motorental_PHP_OOP/` in your browser.
5. Open Motorcycles and try searching for `Honda`.
6. Open Booking and submit a test booking using sample information.
7. Check `data/bookings.json` inside the project folder to confirm that the sample record was saved.

Do not open PHP files by double-clicking them. PHP must run through a server such as XAMPP.

## Final project requirements and rubric checklist

- [ ] **Functional suitability (25%)** - open all pages, search motorcycles, and submit a valid booking; also test missing fields and invalid dates.
- [ ] **Performance efficiency (10%)** - check that pages and resources load normally.
- [ ] **Compatibility (5%)** - test in the browser used for the presentation and another available browser.
- [ ] **Usability (15%)** - check navigation, labels, readable content, and clear messages.
- [ ] **Reliability (10%)** - submit multiple sample bookings and confirm the JSON remains valid.
- [ ] **Security (15%)** - validate values in PHP, escape displayed values, keep booking data out of public page listings, and retain the `data/.htaccess` rule on Apache hosting.
- [ ] **Maintainability (10%)** - keep pages, class, CSS, JavaScript, and data in separate files/folders.
- [ ] **Portability (10%)** - test on desktop and mobile and confirm the chosen PHP host supports PHP and writable JSON storage.

## Deployment note

GitHub stores the project source code, but GitHub Pages does not run PHP. The final course guideline asks for a working website URL, so deploy this project to a PHP-compatible hosting service. After deployment, test every page and the booking form using the public URL. The `data/.htaccess` file blocks direct access to the data folder on Apache servers; other server types need their own access rule.

## Presentation guide

1. Explain the purpose of RideX Motorental and its intended users.
2. Open Home, About Us, Motorcycles, Booking, and Contact.
3. Search for a motorcycle and explain how GET retrieves the search value.
4. Click **Rent Now** and explain how GET carries the selected motorcycle to the Booking page.
5. Submit a sample booking and explain how POST sends the form values to PHP.
6. Show the motorcycle array and `foreach` loop in `motorcycles.php`.
7. Show the `Booking` class, its property, constructor, object, and method.
8. Explain how CSS styles the pages and how JavaScript checks fields and estimates the rental price.

## Project limitations

This is a classroom demonstration, not a production rental service. It does not include online payments, customer accounts, a staff dashboard, or real-time motorcycle availability. The booking file is not displayed on the public website. Use sample information only; do not collect real customer personal information for a class demo. Before using this for a real business, add proper authentication, stronger data protection, HTTPS, and a database or suitable storage service.
