# Payment Integration Guide

This LMS system supports both **Stripe** and **Razorpay** payment gateways for processing course payments.

## Table of Contents

-   [Stripe Setup](#stripe-setup)
-   [Razorpay Setup](#razorpay-setup)
-   [Testing Payment](#testing-payment)
-   [Environment Configuration](#environment-configuration)

---

## Stripe Setup

### 1. Create a Stripe Account

1. Go to [https://stripe.com](https://stripe.com)
2. Click "Sign up" and create an account
3. Complete the account verification process

### 2. Get API Keys

1. Go to your Stripe Dashboard
2. Navigate to **Developers > API keys**
3. Copy your **Publishable key** and **Secret key**

### 3. Configure Environment Variables

Add the following to your `.env` file:

```env
STRIPE_KEY=pk_test_your_publishable_key_here
STRIPE_SECRET=sk_test_your_secret_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
```

### 4. Test Mode

-   Use test API keys (starting with `pk_test_` and `sk_test_`) for development
-   Test card numbers:
    -   **Success**: `4242 4242 4242 4242`
    -   **Decline**: `4000 0000 0000 0002`
    -   Any future expiry date and any 3-digit CVC

### 5. Production Mode

1. Activate your Stripe account
2. Go to **Developers > API keys**
3. Toggle to view **Live** keys
4. Replace test keys with live keys in `.env`

---

## Razorpay Setup

### 1. Create a Razorpay Account

1. Go to [https://razorpay.com](https://razorpay.com)
2. Click "Sign Up" and create an account
3. Complete KYC verification for live mode

### 2. Get API Keys

1. Go to Razorpay Dashboard
2. Navigate to **Settings > API Keys**
3. Generate API keys or copy existing ones

### 3. Configure Environment Variables

Add the following to your `.env` file:

```env
RAZORPAY_KEY=rzp_test_your_key_id_here
RAZORPAY_SECRET=your_secret_key_here
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret_here
```

### 4. Test Mode

-   Use test API keys (starting with `rzp_test_`) for development
-   Test card numbers:
    -   **Success**: Any valid card number (e.g., `4111 1111 1111 1111`)
    -   **Failure**: Use invalid CVV or expired date
    -   **OTP**: Use `1234` for test mode

### 5. Production Mode

1. Complete KYC verification
2. Navigate to **Settings > API Keys > Live Mode**
3. Generate live API keys
4. Replace test keys with live keys in `.env`

---

## Testing Payment

### Test with Stripe

1. Set `PAYMENT_GATEWAY=stripe` in `.env` (or leave as default)
2. Use test API keys
3. Select a paid course
4. Click "Buy Now"
5. Choose Stripe payment method
6. Use test card: `4242 4242 4242 4242`
7. Use any future date and any 3-digit CVC

### Test with Razorpay

1. Set `PAYMENT_GATEWAY=razorpay` in `.env` (optional)
2. Use test API keys
3. Select a paid course
4. Click "Buy Now"
5. Choose Razorpay payment method
6. Use test card or UPI
7. Enter OTP `1234` when prompted

---

## Environment Configuration

### Complete Payment Configuration

```env
# Default Payment Gateway (stripe or razorpay)
PAYMENT_GATEWAY=stripe

# Stripe Configuration
STRIPE_KEY=pk_test_your_key_here
STRIPE_SECRET=sk_test_your_secret_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here

# Razorpay Configuration
RAZORPAY_KEY=rzp_test_your_key_here
RAZORPAY_SECRET=your_secret_key_here
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret_here
```

### Gateway Selection

-   Both gateways can be enabled simultaneously
-   Students can choose their preferred payment method at checkout
-   If only one gateway is configured, only that option will be available
-   If no gateway is configured, students will see an error message

---

## Features

### Implemented Features

✅ **Dual Gateway Support** - Stripe and Razorpay integration  
✅ **Automatic Enrollment** - Students enrolled after successful payment  
✅ **Payment History** - Complete transaction history for students  
✅ **Secure Processing** - PCI-compliant payment handling  
✅ **Payment Verification** - Server-side verification for both gateways  
✅ **Database Records** - All payments stored with transaction details  
✅ **Error Handling** - Graceful handling of payment failures  
✅ **Cancellation Support** - Users can cancel and retry payments

### Payment Flow

1. Student clicks "Buy Now" on a paid course
2. Redirected to checkout page with gateway selection
3. Select payment method (Stripe or Razorpay)
4. Complete payment on secure gateway page
5. Payment verified on server
6. Enrollment created automatically
7. Redirected to course learning page

---

## Admin Features

### View Payments

Admins can view all payments in the system:

-   Navigate to Admin Dashboard
-   Check payment statistics
-   View transaction details

### Payment Records

Each payment includes:

-   Transaction ID
-   Course details
-   User information
-   Amount and currency
-   Payment method
-   Payment status
-   Timestamp

---

## Troubleshooting

### Common Issues

**Problem**: Payment page shows "Payment gateways are not configured"  
**Solution**: Add API keys to `.env` file and restart the server

**Problem**: Stripe payment fails with "Invalid API key"  
**Solution**: Verify that `STRIPE_SECRET` is correct and matches the mode (test/live)

**Problem**: Razorpay modal doesn't open  
**Solution**: Check browser console for errors, ensure `RAZORPAY_KEY` is set correctly

**Problem**: Payment succeeds but enrollment fails  
**Solution**: Check server logs, ensure database connection is working

### Support

For payment gateway specific issues:

-   **Stripe**: [https://support.stripe.com](https://support.stripe.com)
-   **Razorpay**: [https://razorpay.com/support](https://razorpay.com/support)

---

## Security Notes

⚠️ **Important Security Reminders**:

1. Never commit API keys to version control
2. Keep `.env` file secure and private
3. Use environment variables for all sensitive data
4. Enable webhook signature verification in production
5. Use HTTPS in production for secure payment processing
6. Regularly rotate API keys
7. Monitor payment logs for suspicious activity

---

## Production Checklist

Before going live:

-   [ ] Replace all test API keys with live keys
-   [ ] Enable HTTPS on your domain
-   [ ] Complete KYC verification (for Razorpay)
-   [ ] Test payment flow with real cards
-   [ ] Set up webhook endpoints (optional)
-   [ ] Configure proper error logging
-   [ ] Set up payment monitoring
-   [ ] Review refund policies
-   [ ] Test on multiple devices and browsers

---

## Webhook Setup (Optional)

### Stripe Webhooks

1. Go to **Developers > Webhooks** in Stripe Dashboard
2. Add endpoint: `https://yourdomain.com/webhooks/stripe`
3. Select events: `checkout.session.completed`, `payment_intent.succeeded`
4. Copy webhook signing secret to `STRIPE_WEBHOOK_SECRET`

### Razorpay Webhooks

1. Go to **Settings > Webhooks** in Razorpay Dashboard
2. Add webhook URL: `https://yourdomain.com/webhooks/razorpay`
3. Select events: `payment.authorized`, `payment.captured`
4. Copy webhook secret to `RAZORPAY_WEBHOOK_SECRET`

---

## Currency Configuration

### Stripe

-   Default currency: USD
-   Change in `config/payment.php`: `'currency' => 'usd'`
-   Supported: USD, EUR, GBP, and 135+ other currencies

### Razorpay

-   Default currency: INR
-   Change in `config/payment.php`: `'currency' => 'INR'`
-   Primarily supports INR (Indian Rupee)

---

## License

This payment integration is part of the LMS system and follows the same license terms.
