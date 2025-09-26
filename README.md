# Lab Exam Library System (Lab_Exam_LibSys)

A comprehensive PHP-based library management system with responsive web design, REST API, and full CRUD operations.

## Features

### 🏛️ Core Functionality
- **Dashboard** with statistics cards and weather API integration
- **Student Management** - Complete CRUD operations
- **Book Management** - Full book catalog with author and category relationships
- **Author Management** - Author database with book relationships
- **Category Management** - Book categorization system
- **Borrow/Return System** - Track book loans and returns
- **Librarian Management** - Staff management with role types

### 🎨 Responsive Web Design (RWD)
- **Fluid Grid System** - Responsive layout that adapts to all screen sizes
- **Flexible Images** - Optimized for different devices
- **Media Queries** - Mobile-first approach with breakpoints
- **Modern UI/UX** - Clean, professional design with smooth animations

### 🔌 REST API
- **GET** - Retrieve data for all entities
- **POST** - Create new records
- **PUT** - Update existing records
- **DELETE** - Remove records
- **JSON Response Format** - Consistent API responses
- **CORS Support** - Cross-origin resource sharing enabled

### 📊 Dashboard Features
- Total Books count
- Total Students count
- Borrowed Books count
- Returned Books count
- Recent borrows table
- Weather API integration (OpenWeatherMap)

## Database Schema

### Tables
1. **Students** (Student_ID, Name, Email, Username, Password)
2. **Books** (Book_ID, Title, Author_ID, Publisher, Edition, ISBN, Category_ID)
3. **Authors** (Author_ID, Name, Email)
4. **Book_Categories** (Category_ID, Description)
5. **Borrowed_Books** (ID, Book_ID, Student_ID, Date_Borrowed, Date_Returned, Lib_ID)
6. **Librarian** (Lib_ID, Name, Email, Type_ID)

### Relationships
- Books → Authors (Many-to-One)
- Books → Categories (Many-to-One)
- Borrowed_Books → Books (Many-to-One)
- Borrowed_Books → Students (Many-to-One)
- Borrowed_Books → Librarian (Many-to-One)

## Installation Instructions

### Prerequisites
1. **Apache Server** (XAMPP, WAMP, or LAMP)
2. **MySQL Database Server**
3. **PHP 7.4+** with PDO extension
4. **Web Browser** (Chrome, Firefox, Safari, Edge)

### Setup Steps

1. **Clone/Download the Project**
   ```bash
   # If using Git
   git clone <repository-url>
   
   # Or download and extract the ZIP file
   ```

2. **Place in Web Server Directory**
   ```
   # For XAMPP
   C:\xampp\htdocs\Lab_Exam_LibSys\
   
   # For WAMP
   C:\wamp64\www\Lab_Exam_LibSys\
   
   # For LAMP
   /var/www/html/Lab_Exam_LibSys/
   ```

3. **Database Setup**
   ```sql
   -- Create database
   CREATE DATABASE lab_exam_libsys;
   
   -- Import the schema
   mysql -u root -p lab_exam_libsys < database/schema.sql
   ```

4. **Configure Database Connection**
   - Edit `config/database.php`
   - Update connection parameters if needed:
   ```php
   private $host = "localhost";
   private $db_name = "lab_exam_libsys";
   private $username = "root";
   private $password = ""; // Your MySQL password
   ```

5. **Start Services**
   - Start Apache server
   - Start MySQL server
   - Open browser and navigate to: `http://localhost/Lab_Exam_LibSys/`

## Usage

### Web Interface
1. **Dashboard** - View system statistics and recent activity
2. **Students** - Add, edit, delete student records
3. **Books** - Manage book catalog with author and category assignments
4. **Authors** - Maintain author database
5. **Categories** - Organize books by categories
6. **Borrow/Return** - Process book loans and returns
7. **Librarian** - Manage library staff

### API Endpoints

#### Students API (`/api/students.php`)
- `GET /api/students.php` - Get all students
- `GET /api/students.php/{id}` - Get specific student
- `POST /api/students.php` - Create new student
- `PUT /api/students.php/{id}` - Update student
- `DELETE /api/students.php/{id}` - Delete student

#### Books API (`/api/books.php`)
- `GET /api/books.php` - Get all books with author/category info
- `GET /api/books.php/{id}` - Get specific book
- `POST /api/books.php` - Create new book
- `PUT /api/books.php/{id}` - Update book
- `DELETE /api/books.php/{id}` - Delete book

#### Authors API (`/api/authors.php`)
- `GET /api/authors.php` - Get all authors
- `GET /api/authors.php/{id}` - Get specific author
- `POST /api/authors.php` - Create new author
- `PUT /api/authors.php/{id}` - Update author
- `DELETE /api/authors.php/{id}` - Delete author

#### Categories API (`/api/categories.php`)
- `GET /api/categories.php` - Get all categories
- `GET /api/categories.php/{id}` - Get specific category
- `POST /api/categories.php` - Create new category
- `PUT /api/categories.php/{id}` - Update category
- `DELETE /api/categories.php/{id}` - Delete category

#### Borrowed Books API (`/api/borrowed_books.php`)
- `GET /api/borrowed_books.php` - Get all borrowed books
- `GET /api/borrowed_books.php/{id}` - Get specific borrowed book
- `POST /api/borrowed_books.php` - Borrow a book
- `PUT /api/borrowed_books.php/{id}` - Return a book
- `DELETE /api/borrowed_books.php/{id}` - Delete borrowed book record

#### Librarians API (`/api/librarians.php`)
- `GET /api/librarians.php` - Get all librarians
- `GET /api/librarians.php/{id}` - Get specific librarian
- `POST /api/librarians.php` - Create new librarian
- `PUT /api/librarians.php/{id}` - Update librarian
- `DELETE /api/librarians.php/{id}` - Delete librarian

### API Usage Examples

#### Create a Student
```bash
curl -X POST http://localhost/Lab_Exam_LibSys/api/students.php \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "username": "johndoe",
    "password": "password123"
  }'
```

#### Get All Books
```bash
curl -X GET http://localhost/Lab_Exam_LibSys/api/books.php
```

#### Borrow a Book
```bash
curl -X POST http://localhost/Lab_Exam_LibSys/api/borrowed_books.php \
  -H "Content-Type: application/json" \
  -d '{
    "book_id": 1,
    "student_id": 1,
    "lib_id": 1
  }'
```

## Responsive Design Features

### Breakpoints
- **Mobile**: < 480px
- **Tablet**: 480px - 768px
- **Desktop**: > 768px

### RWD Principles Applied
1. **Fluid Grids** - Flexible column system that adapts to screen size
2. **Flexible Images** - Images scale with container width
3. **Media Queries** - CSS rules for different screen sizes
4. **Mobile-First** - Design starts with mobile and scales up

### CSS Framework
- Custom responsive CSS framework
- Flexbox-based grid system
- Modern CSS3 features (gradients, shadows, animations)
- Font Awesome icons integration

## Weather API Integration

The dashboard includes weather information using OpenWeatherMap API:
- **API**: OpenWeatherMap (free tier)
- **Location**: Manila (configurable)
- **Features**: Temperature, weather description, humidity, wind speed
- **Note**: Requires API key configuration for production use

## Security Features

- **Password Hashing** - Bcrypt password encryption
- **SQL Injection Prevention** - PDO prepared statements
- **Input Validation** - Server-side validation
- **XSS Protection** - HTML entity encoding

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## File Structure

```
Lab_Exam_LibSys/
├── api/                    # REST API endpoints
│   ├── students.php
│   ├── books.php
│   ├── authors.php
│   ├── categories.php
│   ├── borrowed_books.php
│   └── librarians.php
├── assets/
│   └── css/
│       └── style.css      # Responsive CSS framework
├── config/
│   └── database.php       # Database connection
├── database/
│   └── schema.sql         # Database schema
├── includes/
│   ├── header.php         # Common header
│   └── footer.php         # Common footer
├── index.php              # Dashboard
├── students.php           # Students management
├── books.php              # Books management
├── authors.php            # Authors management
├── categories.php         # Categories management
├── borrow_return.php      # Borrow/Return system
├── librarian.php          # Librarian management
└── README.md             # This file
```

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check MySQL service is running
   - Verify database credentials in `config/database.php`
   - Ensure database `lab_exam_libsys` exists

2. **Page Not Loading**
   - Check Apache service is running
   - Verify file permissions
   - Check for PHP errors in logs

3. **API Not Working**
   - Ensure proper URL rewriting
   - Check CORS headers
   - Verify JSON content-type headers

4. **Responsive Design Issues**
   - Clear browser cache
   - Check CSS file loading
   - Verify viewport meta tag

## Development Notes

- Built with PHP 7.4+ and MySQL 5.7+
- Uses PDO for database operations
- Implements RESTful API design
- Follows responsive web design principles
- Includes sample data for testing
- Ready for production deployment

## License

This project is created for educational purposes as part of a laboratory examination.

---

**Created by**: [Your Name]  
**Date**: 2024  
**Purpose**: Laboratory Examination - Prelim