const mongoose = require('mongoose');

const packageSchema = new mongoose.Schema({
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String,
        required: true
    },
    duration: {
        type: String,
        required: true
    },
    locations: [{
        type: String
    }],
    dates: {
        start: Date,
        end: Date
    },
    pricing: {
        adult: {
            type: Number,
            required: true
        },
        single: {
            type: Number,
            required: true
        },
        childSixToEleven: {
            type: Number,
            required: true
        },
        childTwoToFive: {
            type: Number,
            required: true
        },
        infant: {
            type: Number,
            required: true
        }
    },
    seatsAvailable: {
        type: Number,
        required: true
    },
    itinerary: [{
        day: {
            type: Number,
            required: true
        },
        title: {
            type: String,
            required: true
        },
        description: {
            type: String,
            required: true
        }
    }],
    inclusions: [{
        type: String
    }],
    exclusions: [{
        type: String
    }],
    images: [{
        type: String  // URLs to images
    }],
    mapLocation: {
        type: String  // Google Maps URL or coordinates
    },
    createdAt: {
        type: Date,
        default: Date.now
    },
    updatedAt: {
        type: Date,
        default: Date.now
    }
});

// Update the updatedAt timestamp before saving
packageSchema.pre('save', function(next) {
    this.updatedAt = Date.now();
    next();
});

module.exports = mongoose.model('Package', packageSchema); 