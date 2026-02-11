import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { Calendar, Ticket, User, LogOut, Loader2, Sparkles } from 'lucide-react';

export default function Dashboard({ user, token, onLogout }) {
    const [bookings, setBookings] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchBookings();
    }, []);

    const fetchBookings = async () => {
        try {
            const response = await axios.get('/api/me/bookings', {
                headers: { Authorization: `Bearer ${token}` }
            });
            setBookings(response.data.data);
        } catch (err) {
            console.error('Failed to fetch bookings', err);
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="max-w-6xl mx-auto px-4 py-8">
            {/* Header */}
            <header className="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div className="flex items-center gap-4">
                    <div className="w-16 h-16 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <User className="w-8 h-8 text-white" />
                    </div>
                    <div>
                        <h1 className="text-2xl font-bold text-white flex items-center gap-2">
                            Welcome back, {user.name}
                            <Sparkles className="w-5 h-5 text-yellow-400" />
                        </h1>
                        <p className="text-gray-400">Managing your event bookings</p>
                    </div>
                </div>
                <button
                    onClick={onLogout}
                    className="flex items-center gap-2 bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white px-6 py-2.5 rounded-2xl transition-all border border-gray-700"
                >
                    <LogOut className="w-5 h-5" />
                    Sign Out
                </button>
            </header>

            {/* Content Swiper/Grid */}
            <div className="space-y-8">
                <div className="flex items-center justify-between">
                    <h2 className="text-xl font-semibold flex items-center gap-3">
                        <Ticket className="w-6 h-6 text-purple-400" />
                        My Booked Events
                    </h2>
                    <span className="bg-blue-600/10 text-blue-400 px-4 py-1.5 rounded-full text-sm border border-blue-500/20">
                        {bookings.length} Bookings
                    </span>
                </div>

                {loading ? (
                    <div className="flex flex-col items-center justify-center py-20 text-gray-500">
                        <Loader2 className="w-10 h-10 animate-spin mb-4" />
                        <p>Loading your bookings...</p>
                    </div>
                ) : bookings.length === 0 ? (
                    <div className="text-center py-20 bg-gray-900/30 rounded-3xl border border-dashed border-gray-800">
                        <Ticket className="w-16 h-16 text-gray-700 mx-auto mb-4" />
                        <p className="text-gray-400 text-lg">No bookings found yet.</p>
                        <p className="text-gray-600 mt-2">Check out the documentation to see how to book events!</p>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {bookings.map((booking) => (
                            <div
                                key={booking.id}
                                className="group relative bg-gray-900 border border-gray-800 hover:border-blue-500/50 rounded-3xl p-6 transition-all duration-300 hover:shadow-2xl hover:shadow-blue-500/10 flex flex-col justify-between"
                            >
                                <div>
                                    <div className="flex items-start justify-between mb-4">
                                        <div className="p-3 bg-blue-600/10 rounded-2xl border border-blue-500/20 text-blue-400 group-hover:scale-110 transition-transform">
                                            <Calendar className="w-6 h-6" />
                                        </div>
                                        <span className="text-[10px] uppercase font-bold tracking-widest text-gray-500">
                                            ID #{booking.id}
                                        </span>
                                    </div>
                                    <h3 className="text-xl font-bold text-white mb-2 leading-tight">
                                        {booking.event.title}
                                    </h3>
                                    <p className="text-gray-400 text-sm flex items-center gap-2 mb-6">
                                        <Calendar className="w-4 h-4 text-purple-400" />
                                        {booking.event.starts_at}
                                    </p>
                                </div>
                                <div className="pt-4 border-t border-gray-800 flex items-center justify-between text-xs text-gray-500">
                                    <span>Joined on {new Date(booking.created_at).toLocaleDateString()}</span>
                                    <span className="bg-green-500/10 text-green-400 px-2 py-1 rounded-lg">Confirmed</span>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}
