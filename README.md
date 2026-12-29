# Smarfle Booking for Concrete CMS

Adds your [Smarfle](https://www.smarfle.com) online booking form and a Book now button to a Concrete CMS site. Smarfle is field service software for home service businesses such as pest control, cleaning, lawn care, HVAC and plumbing companies.

Visitors pick a service, a day and a time that is open in your Smarfle calendar. The booking arrives in Smarfle as a job or, if you approve bookings yourself, as a request.

## Requirements

- Concrete CMS 9.3 or newer and PHP 8.1 or newer
- A Smarfle account with online booking turned on. Smarfle is a paid service, from $19 a month after a 14-day trial. The add-on itself is free.

## Installation

1. Download this repository and put it in the `packages` folder of your site as `packages/smarfle_booking`.
2. In the dashboard, open **Extend Concrete**, find **Smarfle Booking** and press **Install**. Or run `concrete/bin/concrete c5:package:install smarfle_booking`.

## Settings

1. In Smarfle, open **Calendar**, then **Booking Settings**, and copy your booking link.
2. In Concrete, open **System & Settings**, then **Smarfle Booking**, paste the link and save. The page tells you whether the link works and whether it takes bookings.
3. Choose the text and the color of the button. To show a button in the corner of every page, pick a corner under **Floating button on every page**.

Each site of a multisite installation has its own settings.

## Blocks

Both blocks are in the **Forms** group.

- **Smarfle Booking Form** shows the form in the page. It grows and shrinks with its content.
- **Smarfle Book Now Button** opens the form on top of the page. It can have its own text and color.

In both you can choose the service the form starts with, for a page about that service, and a thank-you page of your own.

Without JavaScript, the button and the form lead to your booking page on smarfle.com.

## After a booking

Set a **Thank-you page** to open one of your pages after a booking, for example to count bookings in your analytics. Scripts on the page can also listen for the `smarfle:booked` event:

```js
document.addEventListener('smarfle:booked', (event) => {
  console.log(event.detail.status); // "scheduled" or "requested"
});
```

## Privacy

The form is a frame from `https://www.smarfle.com`. What visitors type goes straight to your Smarfle account and is not stored in Concrete. The add-on sets no cookies of its own.

When you save the settings or edit a block, your server asks `https://www.smarfle.com` for the name and the services of your booking page. It sends only your booking link. The answer is kept for ten minutes. Pages that visitors open never wait for that question.

If your site sends a Content Security Policy, allow `https://www.smarfle.com` in `frame-src`.

## Uninstalling

Uninstalling removes the blocks, the settings page, the settings and the two block tables. Bookings already sent stay in Smarfle.

## Help

Step by step guide: https://www.smarfle.com/docs/concrete-cms

Write to [support@smarfle.com](mailto:support@smarfle.com) or use the [contact page](https://www.smarfle.com/contact).

## License

MIT, see [LICENSE.txt](LICENSE.txt). The Smarfle name and logo belong to Rathly LLC. Smarfle is not affiliated with or endorsed by PortlandLabs, the makers of Concrete CMS.
