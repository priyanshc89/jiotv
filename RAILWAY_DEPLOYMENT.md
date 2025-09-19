# TS-JioTV Railway Deployment Guide

This guide will help you deploy the TS-JioTV application on Railway platform.

## 🚀 Quick Deploy

[![Deploy on Railway](https://railway.app/button.svg)](https://railway.app/template/deploy)

## 📋 Prerequisites

- Railway account (free tier available)
- JioTV credentials (mobile number for OTP login)

## 🔧 Deployment Steps

### Method 1: Deploy from GitHub

1. **Fork this repository** to your GitHub account
2. **Connect to Railway:**
   - Go to [Railway.app](https://railway.app)
   - Sign in with your GitHub account
   - Click "New Project" → "Deploy from GitHub repo"
   - Select your forked repository
   - Railway will automatically detect the PHP configuration

3. **Configure Environment Variables (Optional):**
   - Go to your project settings
   - Add environment variables if needed
   - The app will work with default settings

4. **Deploy:**
   - Railway will automatically build and deploy your app
   - Your app will be available at `https://your-app-name.railway.app`

### Method 2: Deploy from Railway Template

1. Click the "Deploy on Railway" button above
2. Sign in to Railway
3. Follow the deployment wizard
4. Your app will be deployed automatically

## 🎯 Usage

1. **Access your app** at the Railway-provided URL
2. **Login with JioTV credentials:**
   - Enter your mobile number
   - Verify with OTP
3. **Enjoy streaming** JioTV channels with catchup support

## 🔧 Configuration

### Environment Variables

You can set these environment variables in Railway dashboard:

- `RAILWAY_ENVIRONMENT`: Automatically set by Railway
- `RAILWAY_PROJECT_ID`: Automatically set by Railway

### Proxy Support

To enable proxy support for users outside India:

1. Edit `config.ini` file
2. Change `proxy=false` to `proxy=true`
3. Redeploy the application

## 📱 Features

- ✅ Live TV streaming
- ✅ 7-day catchup support
- ✅ OTP-based authentication
- ✅ Mobile-friendly interface
- ✅ Cross-platform compatibility
- ✅ Playlist generation for external players

## 🔒 Security

- Credentials are encrypted and stored locally
- No database required
- HTTPS enabled by default on Railway
- CORS headers configured for streaming

## 🛠️ Troubleshooting

### Common Issues

1. **App not loading:**
   - Check Railway deployment logs
   - Ensure all files are uploaded correctly

2. **Login issues:**
   - Verify JioTV credentials
   - Check if OTP is being sent

3. **Streaming issues:**
   - Check internet connection
   - Verify credentials are valid

### Logs

View deployment logs in Railway dashboard:
1. Go to your project
2. Click on "Deployments"
3. Select your deployment
4. View logs in the "Logs" tab

## 📞 Support

- **GitHub Issues:** [Create an issue](https://github.com/your-username/TS-JioTV/issues)
- **Railway Support:** [Railway Help Center](https://help.railway.app)

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

**Note:** This application is for educational purposes only. Please ensure you have proper rights to stream JioTV content.
