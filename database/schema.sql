-- Create database
CREATE DATABASE IF NOT EXISTS lab_exam_libsys;
USE lab_exam_libsys;

-- Create Authors table
CREATE TABLE Authors (
    Author_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL
);

-- Create Book_Categories table
CREATE TABLE Book_Categories (
    Category_ID INT AUTO_INCREMENT PRIMARY KEY,
    Description VARCHAR(255) NOT NULL
);

-- Create Students table
CREATE TABLE Students (
    Student_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL,
    Username VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL
);

-- Create Librarian table
CREATE TABLE Librarian (
    Lib_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL,
    Type_ID INT NOT NULL
);

-- Create Books table
CREATE TABLE Books (
    Book_ID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(255) NOT NULL,
    Author_ID INT,
    Publisher VARCHAR(255),
    Edition VARCHAR(50),
    ISBN VARCHAR(20) UNIQUE,
    Category_ID INT,
    FOREIGN KEY (Author_ID) REFERENCES Authors(Author_ID) ON DELETE SET NULL,
    FOREIGN KEY (Category_ID) REFERENCES Book_Categories(Category_ID) ON DELETE SET NULL
);

-- Create Borrowed_Books table
CREATE TABLE Borrowed_Books (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    Book_ID INT,
    Student_ID INT,
    Date_Borrowed DATE NOT NULL,
    Date_Returned DATE,
    Lib_ID INT,
    FOREIGN KEY (Book_ID) REFERENCES Books(Book_ID) ON DELETE CASCADE,
    FOREIGN KEY (Student_ID) REFERENCES Students(Student_ID) ON DELETE CASCADE,
    FOREIGN KEY (Lib_ID) REFERENCES Librarian(Lib_ID) ON DELETE SET NULL
);

-- Insert sample data
INSERT INTO Authors (Name, Email) VALUES
('J.K. Rowling', 'jkrowling@email.com'),
('George Orwell', 'gorwell@email.com'),
('Harper Lee', 'hlee@email.com'),
('F. Scott Fitzgerald', 'fscott@email.com');

INSERT INTO Book_Categories (Description) VALUES
('Fiction'),
('Non-Fiction'),
('Science Fiction'),
('Mystery'),
('Romance');

INSERT INTO Students (Name, Email, Username, Password) VALUES
('John Doe', 'john@student.com', 'johndoe', 'password123'),
('Jane Smith', 'jane@student.com', 'janesmith', 'password123'),
('Mike Johnson', 'mike@student.com', 'mikejohnson', 'password123');

INSERT INTO Librarian (Name, Email, Type_ID) VALUES
('Admin Librarian', 'admin@library.com', 1),
('Assistant Librarian', 'assistant@library.com', 2);

INSERT INTO Books (Title, Author_ID, Publisher, Edition, ISBN, Category_ID) VALUES
('Harry Potter and the Philosopher\'s Stone', 1, 'Bloomsbury', '1st', '9780747532699', 1),
('1984', 2, 'Secker & Warburg', '1st', '9780451524935', 1),
('To Kill a Mockingbird', 3, 'J.B. Lippincott & Co.', '1st', '9780061120084', 1),
('The Great Gatsby', 4, 'Charles Scribner\'s Sons', '1st', '9780743273565', 1);
