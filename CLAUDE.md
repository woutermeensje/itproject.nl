# Projectcontext

Lees bij elke taak eerst `about.md` (wat dit platform is en waar het naartoe gaat) en bij content-, design-, SEO- en productwerk ook `klantprofiel.md`.

## Wat doet itproject.nl?

ITproject.nl is een bedrijf gespecialiseerd in het uitvoeren van IT werkzaamheden. Waarbij de nadruk ligt op voornamelijk hardware, Microsoft365 omgevingen, floorwalkers, hardware migraties, software migraties en POS systemen. ITproject.nl is voortgekomen vanuit de vele projecten die wij uitvoeren met Student-inhuren.nl in de IT.

## Alle diensten

De diensten bestaan dus uit ICT projecten, ICT verhuizingen, hardware aansluitingen, hardware migraties, software migraties, floorwalkers, ondersteuning bij migraties naar Office365 of nieuwe Microsoft werkplekken en het aansluiten van nieuwe POS systemen (Point of Sales).

## Ons team

Wij werken met een klein team van studenten en mensen met een passie voor IT die het naast andere projecten leuk vinden om op flexibele basis mee te werken op onze projecten.

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
