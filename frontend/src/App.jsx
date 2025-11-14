import { useState, useEffect } from 'react';
import axios from 'axios';

const API_URL = 'http://localhost:8080/api/playlists';

function App() {
  const [playlists, setPlaylists] = useState([]);
  const [selected, setSelected] = useState(null);
  const [showModal, setShowModal] = useState(false);
  const [playingIndex, setPlayingIndex] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    axios.get(API_URL)
      .then(res => {
        setPlaylists(Array.isArray(res.data) ? res.data : res.data.items || []);
        setLoading(false);
      })
      .catch(() => setLoading(false));
  }, []);

  const openPlaylist = (id) => {
    axios.get(`${API_URL}/${id}`)
      .then(res => {
        setSelected(res.data);
        setShowModal(true);
        setPlayingIndex(null);
      });
  };

  const togglePlay = (index) => {
    setPlayingIndex(playingIndex === index ? null : index);
  };

  const getEmbed = (song, index) => {
    const isPlaying = playingIndex === index;

    if (song.source === 'youtube' && isPlaying) {
      const id = song.url.split('v=')[1]?.split('&')[0];
      return id ? (
        <iframe
          className="w-full h-64 rounded-lg shadow-lg"
          src={`https://www.youtube.com/embed/${id}?autoplay=1`}
          allow="accelerometer; autoplay; encrypted-media"
          allowFullScreen
        />
      ) : null;
    }

    if (song.source === 'spotify' && isPlaying) {
      const id = song.url.split('/').pop().split('?')[0];
      return (
        <iframe
          className="w-full h-20 rounded-lg"
          src={`https://open.spotify.com/embed/track/${id}`}
          allow="encrypted-media"
        />
      );
    }

    return null;
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white">
      {/* Header */}
      <header className="text-center py-12 px-4">
        <h1 className="text-5xl font-bold mb-3 bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-400">
          Playlist Player
        </h1>
        <p className="text-purple-200">Pilih playlist dan nikmati lagu favoritmu</p>
      </header>

      {/* Loading */}
      {loading && (
        <div className="text-center py-20">
          <div className="inline-block animate-spin rounded-full h-12 w-12 border-4 border-purple-500 border-t-transparent"></div>
        </div>
      )}

      {/* Playlists Grid */}
      <main className="max-w-6xl mx-auto px-4 pb-12">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          {playlists.map(p => (
            <div
              key={p.id}
              onClick={() => openPlaylist(p.id)}
              className="bg-white/10 backdrop-blur-md rounded-xl p-6 cursor-pointer hover:bg-white/20 transition-all duration-300 border border-white/20 shadow-lg hover:shadow-xl"
            >
              <h3 className="text-xl font-semibold mb-2 line-clamp-1">{p.title}</h3>
              <p className="text-purple-200 text-sm mb-4 line-clamp-2">
                {p.description || 'Koleksi lagu pilihan'}
              </p>
              <div className="flex items-center justify-between">
                <span className="text-xs bg-purple-500/30 px-3 py-1 rounded-full">
                  {p.songs?.length || 0} lagu
                </span>
                <span className="text-2xl">Play</span>
              </div>
            </div>
          ))}
        </div>
      </main>

      {/* Modal */}
      {showModal && selected && (
        <div className="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div className="bg-gray-900 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-purple-500/50 shadow-2xl">
            <div className="p-6 border-b border-purple-500/30">
              <div className="flex justify-between items-start">
                <div>
                  <h2 className="text-2xl font-bold">{selected.title}</h2>
                  <p className="text-purple-300 text-sm mt-1">
                    {selected.songs?.length || 0} lagu
                  </p>
                </div>
                <button
                  onClick={() => setShowModal(false)}
                  className="text-2xl hover:bg-white/10 rounded-lg p-1 transition"
                >
                  ×
                </button>
              </div>
            </div>

            <div className="p-6 space-y-4">
              {selected.songs?.length > 0 ? (
                selected.songs.map((song, i) => (
                  <div key={i} className="bg-white/5 rounded-lg p-4 border border-white/10">
                    <div className="flex items-center justify-between mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center text-sm font-bold">
                          {i + 1}
                        </div>
                        <div>
                          <h4 className="font-medium">{song.title}</h4>
                          <p className="text-xs text-purple-300 capitalize">
                            {song.source}
                          </p>
                        </div>
                      </div>
                      <button
                        onClick={(e) => {
                          e.stopPropagation();
                          togglePlay(i);
                        }}
                        className={`px-4 py-2 rounded-lg font-medium transition ${
                          playingIndex === i
                            ? 'bg-red-600 hover:bg-red-700'
                            : 'bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700'
                        }`}
                      >
                        {playingIndex === i ? 'Stop' : 'Play'}
                      </button>
                    </div>
                    {getEmbed(song, i)}
                  </div>
                ))
              ) : (
                <p className="text-center text-purple-300 py-8">Belum ada lagu</p>
              )}
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

export default App;