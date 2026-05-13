<?php
session_start();
if (!isset($_SESSION['unohs'])) {
    header("Location: index.php?msg=unauthorized");
    exit;
}

include("conn.php");

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle QR code upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["image"]) && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    header('Content-Type: application/json');
    
    $target_dir = "../images/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Generate unique filename
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $filename = uniqid('qr_') . '.' . $imageFileType;
    $target_file = $target_dir . $filename;

    // Validate file is an image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        echo json_encode(['error' => 'File is not an image.']);
        exit;
    }

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Deactivate existing active image
        $deactivate_query = "UPDATE images SET status=0 WHERE status=1";
        mysqli_query($conn, $deactivate_query);

        // Insert new image as active
        $filename_safe = mysqli_real_escape_string($conn, $filename);
        $sql = "INSERT INTO images (filename, status) VALUES ('$filename_safe', 1)";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => 'QR code uploaded and set as active successfully.', 'filename' => $filename]);
        } else {
            echo json_encode(['error' => 'Failed to update database.']);
        }
    } else {
        echo json_encode(['error' => 'Failed to upload file.']);
    }
    exit;
}

// Handle QR code selection
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['upiid']) && isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    header('Content-Type: application/json');
    
    $a_id = mysqli_real_escape_string($conn, $_POST['upiid']);
    
    // Deactivate all images
    $deactivate_query = "UPDATE images SET status=0";
    mysqli_query($conn, $deactivate_query);
    
    // Set selected image as active
    $activate_query = "UPDATE images SET status=1 WHERE filename='$a_id'";
    if (mysqli_query($conn, $activate_query)) {
        echo json_encode(['success' => 'QR code set as active successfully.']);
    } else {
        echo json_encode(['error' => 'Failed to set QR code as active.']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage QR Code</title>
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/babel-standalone@6.26.0/babel.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .error-boundary {
            padding: 20px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 8px;
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        // Error Boundary Component
        class ErrorBoundary extends React.Component {
            state = { hasError: false };

            static getDerivedStateFromError(error) {
                return { hasError: true };
            }

            render() {
                if (this.state.hasError) {
                    return (
                        <div className="error-boundary">
                            <h2>Something went wrong.</h2>
                            <p>Please refresh the page or try again later.</p>
                        </div>
                    );
                }
                return this.props.children;
            }
        }

        const App = () => {
            const [theme, setTheme] = useState('light');
            const [message, setMessage] = useState(null);
            const [uploading, setUploading] = useState(false);
            const [selecting, setSelecting] = useState(false);
            const [qrCodes, setQrCodes] = useState([]);

            // Load initial QR codes from PHP
            useEffect(() => {
                const qrCodes = <?php
                    $sel_upi = "SELECT * FROM images";
                    $upi_r = mysqli_query($conn, $sel_upi);
                    $qr_codes = [];
                    while ($row = mysqli_fetch_array($upi_r)) {
                        $qr_codes[] = [
                            'id' => $row['id'],
                            'filename' => $row['filename'],
                            'status' => $row['status']
                        ];
                    }
                    echo json_encode($qr_codes);
                ?>;
                setQrCodes(qrCodes);
            }, []);

            // Theme toggle
            const toggleTheme = () => {
                setTheme(theme === 'light' ? 'dark' : 'light');
            };

            // Show message
            const showMessage = (type, text) => {
                setMessage({ type, text });
                setTimeout(() => setMessage(null), 5000);
            };

            // Handle file upload
            const handleUpload = async (e) => {
                e.preventDefault();
                setUploading(true);
                const formData = new FormData(e.target);
                try {
                    const response = await fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    if (data.success) {
                        showMessage('success', data.success);
                        setQrCodes(prev => [{
                            id: Date.now(),
                            filename: data.filename,
                            status: 1
                        }, ...prev.map(qr => ({ ...qr, status: 0 }))]);
                        e.target.reset();
                    } else {
                        showMessage('error', data.error);
                    }
                } catch (error) {
                    showMessage('error', 'An unexpected error occurred.');
                } finally {
                    setUploading(false);
                }
            };

            // Handle QR selection
            const handleSelect = async (e) => {
                e.preventDefault();
                setSelecting(true);
                const formData = new FormData(e.target);
                try {
                    const response = await fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    if (data.success) {
                        showMessage('success', data.success);
                        setQrCodes(prev => prev.map(qr => ({
                            ...qr,
                            status: qr.filename === formData.get('upiid') ? 1 : 0
                        })));
                    } else {
                        showMessage('error', data.error);
                    }
                } catch (error) {
                    showMessage('error', 'An unexpected error occurred.');
                } finally {
                    setSelecting(false);
                }
            };

            return (
                <div className={`min-h-screen transition-colors duration-300 ${theme === 'light' ? 'bg-gray-100' : 'bg-gray-900'}`}>
                    <div className="max-w-4xl mx-auto p-4">
                        {/* Header */}
                        <div className="flex justify-between items-center mb-6">
                            <div className="flex items-center gap-4">
                                <a href="dashboard.php" className={`p-2 rounded-full transition-colors ${theme === 'light' ? 'bg-gray-200 hover:bg-emerald-100' : 'bg-gray-700 hover:bg-emerald-600 text-white'}`}>
                                    <i className="fas fa-arrow-left"></i>
                                </a>
                                <h1 className={`text-2xl font-bold ${theme === 'light' ? 'text-gray-800' : 'text-white'}`}>QR Code Management</h1>
                            </div>
                            <button onClick={toggleTheme} className={`p-2 rounded-full ${theme === 'light' ? 'bg-gray-200' : 'bg-gray-700 text-white'}`}>
                                <i className={`fas ${theme === 'light' ? 'fa-moon' : 'fa-sun'}`}></i>
                            </button>
                        </div>

                        {/* Message */}
                        {message && (
                            <div className={`p-4 rounded-lg mb-6 animate-fade-in ${message.type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                {message.text}
                            </div>
                        )}

                        {/* Upload Form */}
                        <div className={`rounded-xl shadow-lg p-6 mb-6 ${theme === 'light' ? 'bg-white' : 'bg-gray-800'}`}>
                            <h2 className={`text-xl font-semibold mb-4 ${theme === 'light' ? 'text-gray-800' : 'text-white'}`}>Upload New QR Code</h2>
                            <form onSubmit={handleUpload} encType="multipart/form-data" className="space-y-4">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" />
                                <div>
                                    <label className={`block text-sm font-medium mb-1 ${theme === 'light' ? 'text-gray-700' : 'text-gray-200'}`}>
                                        Select QR Code Image
                                    </label>
                                    <input
                                        type="file"
                                        name="image"
                                        accept="image/*"
                                        required
                                        className={`block w-full border rounded-lg p-2 transition-all ${theme === 'light' ? 'border-gray-300 bg-gray-50 focus:ring-emerald-500' : 'border-gray-600 bg-gray-700 text-white focus:ring-emerald-400'}`}
                                    />
                                </div>
                                <button
                                    type="submit"
                                    disabled={uploading}
                                    className={`w-full py-2 px-4 rounded-lg font-semibold transition-all ${theme === 'light' ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-emerald-500 text-white hover:bg-emerald-600'} disabled:opacity-50 disabled:cursor-not-allowed`}
                                >
                                    {uploading ? (
                                        <span>Uploading... <i className="fas fa-spinner animate-spin ml-2"></i></span>
                                    ) : (
                                        'Upload QR Code'
                                    )}
                                </button>
                            </form>
                        </div>

                        {/* Select QR Code */}
                        <div className={`rounded-xl shadow-lg p-6 ${theme === 'light' ? 'bg-white' : 'bg-gray-800'}`}>
                            <h2 className={`text-xl font-semibold mb-4 ${theme === 'light' ? 'text-gray-800' : 'text-white'}`}>Select Active QR Code</h2>
                            <form onSubmit={handleSelect} className="space-y-3">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" />
                                <div className="space-y-2">
                                    {qrCodes.length === 0 ? (
                                        <p className={`text-sm ${theme === 'light' ? 'text-gray-600' : 'text-gray-400'}`}>
                                            No QR codes available. Please upload one.
                                        </p>
                                    ) : (
                                        qrCodes.map(qr => (
                                            <label
                                                key={qr.id}
                                                className={`flex items-center gap-3 p-3 rounded-lg cursor-pointer transition-all border ${theme === 'light' ? 'border-gray-100 hover:bg-gray-50' : 'border-gray-700 hover:bg-gray-700'}`}
                                            >
                                                <input
                                                    type="radio"
                                                    name="upiid"
                                                    value={qr.filename}
                                                    defaultChecked={qr.status === 1}
                                                    className="text-emerald-600 focus:ring-emerald-500 h-4 w-4"
                                                />
                                                <img
                                                    src={`https://bet444.top/images/${qr.filename}`}
                                                    alt="QR Code"
                                                    className="w-10 h-10 rounded-md object-cover border shadow-sm"
                                                />
                                                <span className={`text-sm ${theme === 'light' ? 'text-gray-700' : 'text-gray-200'}`}>
                                                    {qr.filename}
                                                </span>
                                            </label>
                                        ))
                                    )}
                                </div>
                                <button
                                    type="submit"
                                    disabled={selecting}
                                    className={`w-full py-2 px-4 rounded-lg font-semibold transition-all ${theme === 'light' ? 'bg-teal-600 text-white hover:bg-teal-700' : 'bg-teal-500 text-white hover:bg-teal-600'} disabled:opacity-50 disabled:cursor-not-allowed`}
                                >
                                    {selecting ? (
                                        <span>Saving... <i className="fas fa-spinner animate-spin ml-2"></i></span>
                                    ) : (
                                        'Set Active QR Code'
                                    )}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            );
        };

        // Render with Error Boundary
        ReactDOM.render(
            <ErrorBoundary>
                <App />
            </ErrorBoundary>,
            document.getElementById('root')
        );
    </script>
</body>
</html>