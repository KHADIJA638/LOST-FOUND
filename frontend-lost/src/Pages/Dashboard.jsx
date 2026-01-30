import React from "react";

export default function Dashboard() {
  return (
    <div className="min-h-screen bg-gray-100 p-6">
      {/* Header */}
      <header className="mb-6">
        <h1 className="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p className="text-gray-600 mt-1">Bienvenue sur votre tableau de bord</p>
      </header>

      {/* Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
          <h2 className="text-xl font-semibold mb-2">Utilisateurs</h2>
          <p className="text-gray-500">Nombre total d'utilisateurs : 42</p>
        </div>

        <div className="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
          <h2 className="text-xl font-semibold mb-2">Messages</h2>
          <p className="text-gray-500">Nouveaux messages : 7</p>
        </div>

        <div className="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
          <h2 className="text-xl font-semibold mb-2">Notifications</h2>
          <p className="text-gray-500">Notifications non lues : 3</p>
        </div>
      </div>

      {/* Footer */}
      <footer className="mt-12 text-center text-gray-400">
        © 2026 Lost & Found App
      </footer>
    </div>
  );
}
