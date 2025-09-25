🔐 PHP Password Generator

A simple and secure password generator written in PHP. This tool allows users to generate strong, random passwords based on customizable criteria such as length, use of uppercase letters, numbers, and special characters.

📌 Features

✅ Generate random secure passwords

🔢 Customizable password length

🔡 Include/exclude:

Uppercase letters (A-Z)

Lowercase letters (a-z)

Numbers (0-9)

Special characters (!@#$%^&*, etc.)

🔁 Option to generate multiple passwords

💡 Lightweight and easy to integrate

🚀 Getting Started
Prerequisites

PHP 7.0 or higher

Web server (e.g., Apache, Nginx) or CLI access

Installation

Clone or download the repository:

git clone https://github.com/abdullahdevai/PHP_Password_generator.git



Place the project in your server's web root directory or run via command line.

Open index.php (or the main script file) in your browser or terminal.

⚙️ Usage
In a Browser

Navigate to the script via your browser (e.g., http://localhost/php-password-generator/index.php) and configure the settings using the provided form.

Via CLI

If the script supports CLI usage, you can run:

php password-generator.php --length=16 --uppercase=1 --numbers=1 --specials=1

🛠️ Configuration Options
Option	Description	Example
length	Length of the password	16
uppercase	Include uppercase letters	1 or 0
numbers	Include numbers	1 or 0
specials	Include special characters	1 or 0
quantity	Number of passwords to generate	5
🧪 Example Output
Generated Password: T8$gZp!wK1vQ3e@u

🔒 Security Note

This generator uses PHP's random_int() or openssl_random_pseudo_bytes() to ensure cryptographically secure randomness.

📄 License

This project is licensed under the MIT License
.

🤝 Contributing

Contributions are welcome! Please fork the repository and submit a pull request.

🙋‍♂️ Questions?

Feel free to open an issue or contact me at developerabweb@gmail.com
].
