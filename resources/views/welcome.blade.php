<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Appointly - Book Doctor Appointments Instantly</title>
    <meta
      name="description"
      content="Appointly makes booking doctor appointments effortless. Find specialists, pick a time slot, and confirm in seconds."
    />
    <meta name="author" content="Appointly" />
    <meta property="og:title" content="Appointly - Book Doctor Appointments Instantly" />
    <meta
      property="og:description"
      content="Full-stack doctor appointment platform demo with Flutter mobile app and Laravel admin panel."
    />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="/assets/app-home.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="/assets/app-home.png" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="stylesheet" crossorigin href="/assets/index-CuufEprl.css">
  </head>

  <body>
    <nav class="fixed left-0 right-0 top-0 z-50 border-b border-border bg-card/80 backdrop-blur-lg">
      <div class="container mx-auto flex h-16 max-w-6xl items-center gap-8 px-4">
        <a href="#" class="text-xl font-bold text-gradient">Appointly</a>

        <div class="hidden flex-1 items-center gap-8 md:flex">
          <a href="#features" class="text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Features</a>
          <a href="#admin" class="text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Admin Panel</a>
          <a href="#download" class="text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Download</a>
        </div>

        <div class="hidden md:block">
          <a
            href="#download"
            class="inline-flex h-9 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-hero-gradient px-3 text-sm font-medium text-primary-foreground shadow-lg ring-offset-background transition-all duration-300 hover:scale-105 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
          >
            Get the App
          </a>
        </div>

        <button
          type="button"
          id="mobile-menu-button"
          aria-expanded="false"
          aria-controls="mobile-menu"
          aria-label="Toggle navigation menu"
          class="text-foreground md:hidden"
        >
          <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div id="mobile-menu" class="hidden border-b border-border bg-card px-4 pb-4 md:hidden">
        <div class="space-y-3">
          <a href="#features" class="mobile-nav-link block text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Features</a>
          <a href="#admin" class="mobile-nav-link block text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Admin Panel</a>
          <a href="#download" class="mobile-nav-link block text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Download</a>
          <a
            href="#download"
            class="mobile-nav-link inline-flex h-9 w-full items-center justify-center gap-2 whitespace-nowrap rounded-md bg-hero-gradient px-3 text-sm font-medium text-primary-foreground shadow-lg ring-offset-background transition-all duration-300 hover:scale-[1.01] hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
          >
            Get the App
          </a>
        </div>
      </div>
    </nav>

    <main class="min-h-screen">
      <section class="relative overflow-hidden bg-section-gradient pb-20 pt-28">
        <div class="container mx-auto max-w-6xl px-4">
          <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="space-y-6">
              <div class="inline-flex items-center gap-2 rounded-full bg-accent px-4 py-1.5 text-xs font-semibold text-accent-foreground">
                <span aria-hidden="true">🏥</span>
                <span>Doctor Appointment Booking</span>
              </div>

              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2.5 rounded-xl border border-[hsl(207,90%,80%)] bg-[hsl(207,90%,96%)] px-4 py-2.5 shadow-sm">
                  <svg viewBox="0 0 24 24" class="h-6 w-6 text-[hsl(207,90%,45%)]" fill="currentColor" aria-hidden="true">
                    <path d="M14.314 0L2.3 12 6 15.7 21.684.013h-7.357zm.014 11.072L7.857 17.53l6.47 6.47H21.7l-7.372-12.928z" />
                  </svg>
                  <div class="leading-tight">
                    <p class="text-sm font-bold text-[hsl(207,90%,25%)]">Flutter</p>
                    <p class="text-[11px] text-[hsl(207,50%,45%)]">Mobile App</p>
                  </div>
                </div>

                <span class="text-lg font-bold text-muted-foreground">+</span>

                <div class="flex items-center gap-2.5 rounded-xl border border-[hsl(207,90%,80%)] bg-[hsl(207,90%,96%)] px-4 py-2.5 shadow-sm">
                  <svg viewBox="0 0 24 24" class="h-6 w-6 text-[hsl(207,85%,60%)]" fill="currentColor" aria-hidden="true">
                    <path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012a.26.26 0 01-.064-.023L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.009.024-.02.038-.027h.001L4.838.034a.375.375 0 01.376 0L9.525 2.69h.002c.013.008.023.018.037.027.013.009.024.017.033.027.013.014.016.02.023.033a.29.29 0 01.024.058c.003.012.01.02.014.032.009.032.013.065.013.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.011.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.015-.021.023-.032.01-.015.02-.027.033-.046.013-.009.024-.017.037-.027.013-.008.024-.019.037-.027h.002l4.312-2.483a.375.375 0 01.375 0l4.312 2.483c.015.008.026.019.038.027.013.01.024.018.036.027z" />
                  </svg>
                  <div class="leading-tight">
                    <p class="text-sm font-bold text-[hsl(207,90%,25%)]">Laravel</p>
                    <p class="text-[11px] text-[hsl(207,50%,45%)]">Admin Panel</p>
                  </div>
                </div>
              </div>

              <h1 class="text-4xl font-extrabold leading-tight text-foreground md:text-5xl lg:text-6xl">
                Book Doctor<br />
                Appointments<br />
                <span class="text-gradient">Effortlessly</span>
              </h1>

              <p class="max-w-md text-lg text-muted-foreground">
                Find trusted specialists, pick a convenient time, and confirm your booking in seconds. Healthcare made simple.
              </p>

              <div class="flex flex-wrap gap-3 pt-2">
                <a
                  href="#download"
                  class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-hero-gradient px-8 text-sm font-medium text-primary-foreground shadow-lg ring-offset-background transition-all duration-300 hover:scale-105 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M16.365 1.43c0 1.14-.41 2.22-1.1 3-.74.84-1.95 1.5-3.07 1.41-.14-1.08.4-2.24 1.1-3 .77-.85 2.09-1.47 3.07-1.41.03.34 0 .67 0 1zM20.8 17.27c-.6 1.33-.88 1.92-1.65 3.11-1.08 1.67-2.6 3.75-4.49 3.77-1.68.02-2.11-1.09-4.39-1.08-2.28.01-2.75 1.1-4.43 1.08-1.89-.02-3.33-1.9-4.41-3.56C-1.64 14.62.3 8.74 4.2 8.55c1.84-.09 3.58 1.25 4.69 1.25 1.11 0 3.19-1.55 5.38-1.32.92.04 3.5.37 5.16 2.8-4.54 2.48-3.81 8.95 1.37 10z" />
                  </svg>
                  App Store
                </a>
                <a
                  href="#download"
                  class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-md border-2 border-primary px-8 text-sm font-medium text-primary ring-offset-background transition-all duration-300 hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3.61 1.81 13.8 12 3.61 22.19c-.26-.23-.42-.57-.42-.95V2.76c0-.38.16-.72.42-.95zM14.5 12.7l2.17 2.17-9.8 5.58L14.5 12.7zM20.38 10.66c.86.49.86 1.19 0 1.68l-2.62 1.49L15.2 11.3l2.56-2.53 2.62 1.49zM6.87 3.55l9.8 5.58L14.5 11.3 6.87 3.55z" />
                  </svg>
                  Google Play
                </a>
              </div>

              <div class="flex flex-wrap gap-3">
                <a
                  href="https://github.com/example/appointly-flutter-app"
                  target="_blank"
                  rel="noreferrer"
                  class="inline-flex items-center gap-2 rounded-xl border border-[hsl(207,90%,80%)] bg-[hsl(207,90%,96%)] px-4 py-2.5 text-sm font-semibold text-[hsl(207,90%,25%)] shadow-sm transition-transform hover:-translate-y-0.5"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[hsl(207,90%,45%)]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2C6.48 2 2 6.58 2 12.23c0 4.52 2.87 8.35 6.84 9.7.5.1.68-.22.68-.5 0-.24-.01-1.05-.01-1.9-2.78.62-3.37-1.21-3.37-1.21-.46-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .08 1.53 1.06 1.53 1.06.9 1.57 2.35 1.12 2.92.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .85-.28 2.78 1.05A9.36 9.36 0 0 1 12 6.84c.85 0 1.7.12 2.5.36 1.93-1.33 2.78-1.05 2.78-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.07.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.8 0 .28.18.61.69.5A10.24 10.24 0 0 0 22 12.23C22 6.58 17.52 2 12 2z" />
                  </svg>
                  Flutter Source Code
                </a>
                <a
                  href="https://github.com/example/appointly-laravel-admin"
                  target="_blank"
                  rel="noreferrer"
                  class="inline-flex items-center gap-2 rounded-xl border border-[hsl(207,90%,80%)] bg-[hsl(207,90%,96%)] px-4 py-2.5 text-sm font-semibold text-[hsl(207,90%,25%)] shadow-sm transition-transform hover:-translate-y-0.5"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[hsl(207,85%,60%)]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2C6.48 2 2 6.58 2 12.23c0 4.52 2.87 8.35 6.84 9.7.5.1.68-.22.68-.5 0-.24-.01-1.05-.01-1.9-2.78.62-3.37-1.21-3.37-1.21-.46-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .08 1.53 1.06 1.53 1.06.9 1.57 2.35 1.12 2.92.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .85-.28 2.78 1.05A9.36 9.36 0 0 1 12 6.84c.85 0 1.7.12 2.5.36 1.93-1.33 2.78-1.05 2.78-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.07.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.8 0 .28.18.61.69.5A10.24 10.24 0 0 0 22 12.23C22 6.58 17.52 2 12 2z" />
                  </svg>
                  Laravel Source Code
                </a>
              </div>
            </div>

            <div class="flex justify-center">
              <div class="relative flex items-end gap-4 md:gap-6">
                <div class="phone-mockup w-[220px] md:w-[240px]">
                  <img src="/assets/app-home.png" alt="Appointly mobile app home screen" class="w-full" />
                </div>
                <div class="phone-mockup w-[180px] translate-y-8 md:w-[210px]">
                  <img src="/assets/app-booking.png" alt="Appointly booking screen" class="w-full" />
                </div>
                <div class="absolute inset-0 -z-10 scale-125 rounded-full bg-hero-gradient opacity-20 blur-3xl"></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="features" class="bg-background py-24">
        <div class="container mx-auto max-w-6xl px-4">
          <div class="mb-16 space-y-3 text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary">App Features</p>
            <h2 class="text-3xl font-bold text-foreground md:text-4xl">Everything You Need to Book Smarter</h2>
            <p class="mx-auto max-w-lg text-muted-foreground">
              A seamless mobile experience from finding a doctor to confirming your appointment.
            </p>
          </div>

          <div class="grid gap-12 md:grid-cols-2">
            <article class="flex flex-col items-center space-y-5 text-center">
              <div class="phone-mockup w-[200px] md:w-[220px]">
                <img src="/assets/app-doctors.png" alt="Browse Doctors" class="w-full" />
              </div>
              <div class="space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5"></path>
                  </svg>
                </div>
                <h3 class="text-xl font-bold text-foreground">Browse Doctors</h3>
                <p class="mx-auto max-w-sm text-sm leading-relaxed text-muted-foreground">
                  Explore specialists by category, view ratings and reviews, then book with a single tap.
                </p>
              </div>
            </article>

            <article class="flex flex-col items-center space-y-5 text-center">
              <div class="phone-mockup w-[200px] md:w-[220px]">
                <img src="/assets/app-booking.png" alt="Pick Date and Time" class="w-full" />
              </div>
              <div class="space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-5"></path>
                  </svg>
                </div>
                <h3 class="text-xl font-bold text-foreground">Pick Date &amp; Time</h3>
                <p class="mx-auto max-w-sm text-sm leading-relaxed text-muted-foreground">
                  See real-time availability. Choose a date and slot that fits your schedule perfectly.
                </p>
              </div>
            </article>

            <article class="flex flex-col items-center space-y-5 text-center">
              <div class="phone-mockup w-[200px] md:w-[220px]">
                <img src="/assets/app-appointments.png" alt="Track Appointments" class="w-full" />
              </div>
              <div class="space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v6l4 2"></path>
                  </svg>
                </div>
                <h3 class="text-xl font-bold text-foreground">Track Appointments</h3>
                <p class="mx-auto max-w-sm text-sm leading-relaxed text-muted-foreground">
                  View all upcoming and past appointments in one place. Never miss a visit again.
                </p>
              </div>
            </article>

            <article class="flex flex-col items-center space-y-5 text-center">
              <div class="phone-mockup w-[200px] md:w-[220px]">
                <img src="/assets/app-confirmed.png" alt="Instant Confirmation" class="w-full" />
              </div>
              <div class="space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.8 5.67 6.27.91-4.54 4.43 1.07 6.26L12 17.77 6.4 20.27l1.07-6.26L2.93 9.58l6.27-.91L12 3z"></path>
                  </svg>
                </div>
                <h3 class="text-xl font-bold text-foreground">Instant Confirmation</h3>
                <p class="mx-auto max-w-sm text-sm leading-relaxed text-muted-foreground">
                  Get booking confirmation immediately with all the details you need at a glance.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section id="admin" class="bg-section-gradient py-24">
        <div class="container mx-auto max-w-6xl px-4">
          <div class="mb-16 space-y-3 text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary">Admin Panel</p>
            <h2 class="text-3xl font-bold text-foreground md:text-4xl">Powerful Dashboard for Full Control</h2>
            <p class="mx-auto max-w-lg text-muted-foreground">
              Manage doctors, specialties, appointments and more from a single, intuitive admin panel.
            </p>
          </div>

          <div class="mb-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex items-center gap-3 rounded-xl bg-card p-4 shadow-card">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V3h-8v18zM3 21h8v-6H3v6z"></path>
                </svg>
              </div>
              <span class="text-sm font-semibold text-foreground">Operations Overview</span>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-card p-4 shadow-card">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"></path>
                </svg>
              </div>
              <span class="text-sm font-semibold text-foreground">Appointment Management</span>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-card p-4 shadow-card">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <span class="text-sm font-semibold text-foreground">Doctor Management</span>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-card p-4 shadow-card">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.43 12.98A7.99 7.99 0 0 0 12 5a7.99 7.99 0 0 0-7.43 7.98M12 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm0 0v3m0-17V2m8.49 6.5 2.12-2.12M1.39 18.61l2.12-2.12M22 12h-3M5 12H2m18.61 6.61-2.12-2.12M3.51 6.38 5.63 8.5"></path>
                </svg>
              </div>
              <span class="text-sm font-semibold text-foreground">Specialties &amp; Schedules</span>
            </div>
          </div>

          <div class="space-y-10">
            <figure class="space-y-3">
              <div class="overflow-hidden rounded-2xl border border-border shadow-card-hover">
                <img src="/assets/admin-dashboard.png" alt="Admin dashboard overview" class="w-full" />
              </div>
              <figcaption class="text-center text-sm text-muted-foreground">
                Real-time operations overview with key metrics and today&apos;s appointments
              </figcaption>
            </figure>

            <figure class="space-y-3">
              <div class="overflow-hidden rounded-2xl border border-border shadow-card-hover">
                <img src="/assets/admin-appointments.png" alt="Manage appointments" class="w-full" />
              </div>
              <figcaption class="text-center text-sm text-muted-foreground">
                View, filter, and manage all appointments with status tracking
              </figcaption>
            </figure>

            <figure class="space-y-3">
              <div class="overflow-hidden rounded-2xl border border-border shadow-card-hover">
                <img src="/assets/admin-specialities.png" alt="Manage specialties" class="w-full" />
              </div>
              <figcaption class="text-center text-sm text-muted-foreground">
                Configure specialties and departments with full CRUD capabilities
              </figcaption>
            </figure>
          </div>
        </div>
      </section>

      <section id="download" class="bg-background py-24">
        <div class="container mx-auto max-w-6xl px-4">
          <div class="relative overflow-hidden rounded-3xl bg-hero-gradient p-12 text-center md:p-16">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,hsl(200_80%_65%/0.4),transparent_60%)]"></div>
            <div class="relative z-10 mx-auto max-w-lg space-y-6">
              <h2 class="text-3xl font-bold text-primary-foreground md:text-4xl">
                Ready to Simplify Your Healthcare?
              </h2>
              <p class="text-lg text-primary-foreground/80">
                Download Appointly today and start booking doctor appointments in seconds.
              </p>
              <div class="flex flex-wrap justify-center gap-4 pt-2">
                <a
                  href="#"
                  class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-card px-8 text-sm font-medium text-foreground shadow-lg ring-offset-background transition-colors hover:bg-card/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M16.365 1.43c0 1.14-.41 2.22-1.1 3-.74.84-1.95 1.5-3.07 1.41-.14-1.08.4-2.24 1.1-3 .77-.85 2.09-1.47 3.07-1.41.03.34 0 .67 0 1zM20.8 17.27c-.6 1.33-.88 1.92-1.65 3.11-1.08 1.67-2.6 3.75-4.49 3.77-1.68.02-2.11-1.09-4.39-1.08-2.28.01-2.75 1.1-4.43 1.08-1.89-.02-3.33-1.9-4.41-3.56C-1.64 14.62.3 8.74 4.2 8.55c1.84-.09 3.58 1.25 4.69 1.25 1.11 0 3.19-1.55 5.38-1.32.92.04 3.5.37 5.16 2.8-4.54 2.48-3.81 8.95 1.37 10z" />
                  </svg>
                  App Store
                </a>
                <a
                  href="#"
                  class="inline-flex h-11 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-card px-8 text-sm font-medium text-foreground shadow-lg ring-offset-background transition-colors hover:bg-card/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3.61 1.81 13.8 12 3.61 22.19c-.26-.23-.42-.57-.42-.95V2.76c0-.38.16-.72.42-.95zM14.5 12.7l2.17 2.17-9.8 5.58L14.5 12.7zM20.38 10.66c.86.49.86 1.19 0 1.68l-2.62 1.49L15.2 11.3l2.56-2.53 2.62 1.49zM6.87 3.55l9.8 5.58L14.5 11.3 6.87 3.55z" />
                  </svg>
                  Google Play
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <footer class="border-t border-border bg-card py-10">
        <div class="container mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 md:flex-row">
          <span class="text-lg font-bold text-gradient">Appointly</span>
          <p class="text-sm text-muted-foreground">
            &copy; <span id="footer-year"></span> Appointly. All rights reserved.
          </p>
          <div class="flex gap-6">
            <a href="#" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Privacy</a>
            <a href="#" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Terms</a>
            <a href="#" class="text-sm text-muted-foreground transition-colors hover:text-foreground">Contact</a>
          </div>
        </div>
      </footer>
    </main>

    <script>
      const menuButton = document.getElementById("mobile-menu-button");
      const mobileMenu = document.getElementById("mobile-menu");
      const openIcon = document.getElementById("menu-open-icon");
      const closeIcon = document.getElementById("menu-close-icon");
      const mobileLinks = document.querySelectorAll(".mobile-nav-link");
      const footerYear = document.getElementById("footer-year");

      const setMenuState = (isOpen) => {
        menuButton.setAttribute("aria-expanded", String(isOpen));
        mobileMenu.classList.toggle("hidden", !isOpen);
        openIcon.classList.toggle("hidden", isOpen);
        closeIcon.classList.toggle("hidden", !isOpen);
      };

      menuButton.addEventListener("click", () => {
        const isOpen = menuButton.getAttribute("aria-expanded") === "true";
        setMenuState(!isOpen);
      });

      mobileLinks.forEach((link) => {
        link.addEventListener("click", () => setMenuState(false));
      });

      footerYear.textContent = new Date().getFullYear();
    </script>
  </body>
</html>
