# Laravel-PDF-Secured-Generate
With Password & Permissions


<p align="center">
    <a href="https://laravel.com" target="_blank">
        <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400">
    </a>
   
</p>

# LARAVEL 8

## Note
• copy .env.example to .env
• PDF PASSWORD IS SET IN .env

## Modules

1. Dummy Data UI
2. Generate PDF 
3. PDF
4. Helper
5. Generate PDF API

## To Test

DOWNLOAD PDF WITH ENCRYPTION [PASSWORD & PERMISSION]
1. Run php artisan serve
2. GoTo http://127.0.0.1:8000/index
3. Select Permission
4. Generate PDF

GENERATE PDF VIA POSTMAN NO ENCRYPTION
1. curl --location --request POST 'http://127.0.0.1:8000/api/invoice/1002/stream'


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
